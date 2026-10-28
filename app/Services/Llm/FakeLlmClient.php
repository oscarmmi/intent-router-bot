<?php

namespace App\Services\Llm;

class FakeLlmClient implements LlmClient
{
    public function classify(string $message): IntentClassification
    {
        $message = mb_strtolower($message);

        return match (true) {
            str_contains($message, 'refund') => new IntentClassification('refund', 0.96),
            str_contains($message, 'invoice'), str_contains($message, 'billing'), str_contains($message, 'charged') => new IntentClassification('billing', 0.93),
            str_contains($message, 'how do i') => new IntentClassification('faq', 0.88),
            default => new IntentClassification('handoff', 0.62),
        };
    }
}
