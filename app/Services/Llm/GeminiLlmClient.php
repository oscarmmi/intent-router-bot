<?php

namespace App\Services\Llm;

use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class GeminiLlmClient implements LlmClient
{
    public function classify(string $message): IntentClassification
    {
        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $key = (string) config('services.gemini.key');
        $response = Http::timeout(12)
            ->acceptJson()
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [[
                    'parts' => [[
                        'text' => "Classify the support message as exactly one intent: faq, billing, refund, handoff. Return only JSON with string intent and numeric confidence between 0 and 1. Unknown requests must be handoff. Message: {$message}",
                    ]],
                ]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseSchema' => [
                        'type' => 'OBJECT',
                        'properties' => [
                            'intent' => ['type' => 'STRING', 'enum' => ['faq', 'billing', 'refund', 'handoff']],
                            'confidence' => ['type' => 'NUMBER'],
                        ],
                        'required' => ['intent', 'confidence'],
                    ],
                    'temperature' => 0,
                ],
            ])
            ->throw();

        $text = $response->json('candidates.0.content.parts.0.text');
        $data = is_string($text) ? json_decode($text, true) : null;

        if (! is_array($data) || ! is_string($data['intent'] ?? null) || ! is_numeric($data['confidence'] ?? null)) {
            throw new UnexpectedValueException('Gemini returned an invalid intent classification.');
        }

        return new IntentClassification($data['intent'], (float) $data['confidence']);
    }
}
