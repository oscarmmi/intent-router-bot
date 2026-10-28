<?php

namespace App\Services\Llm;

interface LlmClient
{
    public function classify(string $message): IntentClassification;
}
