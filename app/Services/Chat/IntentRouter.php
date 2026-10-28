<?php

namespace App\Services\Chat;

use App\Models\ChatTurn;
use App\Models\FaqArticle;
use App\Services\Llm\FakeLlmClient;
use App\Services\Llm\IntentClassification;
use App\Services\Llm\LlmClient;
use Illuminate\Support\Facades\DB;
use Throwable;

class IntentRouter
{
    private const INTENTS = ['faq', 'billing', 'refund', 'handoff'];

    public function __construct(private readonly LlmClient $llmClient) {}

    /** @return array{user: ChatTurn, bot: ChatTurn, handler: string, confidence: float} */
    public function respond(string $sessionKey, string $message): array
    {
        try {
            $classification = $this->llmClient->classify($message);
        } catch (Throwable) {
            // A temporary provider failure should never prevent the support flow from replying.
            $classification = app(FakeLlmClient::class)->classify($message);
        }

        if (! in_array($classification->intent, self::INTENTS, true)) {
            $classification = new IntentClassification('handoff', 0.0);
        }

        $intent = $classification->intent;
        $handler = $intent;
        $reply = match ($intent) {
            'faq' => $this->faqAnswer($message),
            'billing' => 'I can help with billing. What is your invoice number?',
            'refund' => 'I can help with a refund request. What is your order ID?',
            default => 'A teammate will take this. Please share a little more detail and we’ll follow up.',
        };

        return DB::transaction(function () use ($sessionKey, $message, $intent, $handler, $reply, $classification): array {
            $userTurn = ChatTurn::query()->create([
                'session_key' => $sessionKey,
                'role' => 'user',
                'text' => $message,
                'intent' => $intent,
            ]);

            $botTurn = ChatTurn::query()->create([
                'session_key' => $sessionKey,
                'role' => 'bot',
                'text' => $reply,
                'intent' => $intent,
            ]);

            $botTurn->intentHits()->create([
                'intent' => $intent,
                'confidence' => max(0, min(1, $classification->confidence)),
                'handler' => $handler,
            ]);

            return [
                'user' => $userTurn,
                'bot' => $botTurn,
                'handler' => $handler,
                'confidence' => max(0, min(1, $classification->confidence)),
            ];
        });
    }

    private function faqAnswer(string $message): string
    {
        $terms = array_filter(preg_split('/\W+/u', mb_strtolower($message)) ?: [], fn (string $term): bool => mb_strlen($term) > 2);
        $bestArticle = null;
        $bestScore = 0;

        foreach (FaqArticle::query()->get() as $article) {
            $score = 0;
            $searchable = mb_strtolower($article->question.' '.implode(' ', $article->keywords));

            foreach ($terms as $term) {
                if (str_contains($searchable, $term)) {
                    $score++;
                }
            }

            if ($score > $bestScore) {
                $bestArticle = $article;
                $bestScore = $score;
            }
        }

        return $bestArticle !== null
            ? $bestArticle->answer
            : 'I couldn’t find that in our help center. A teammate can help you with this question.';
    }
}
