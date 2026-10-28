<?php

namespace App\Services\Llm;

final readonly class IntentClassification
{
    public function __construct(
        public string $intent,
        public float $confidence,
    ) {}
}
