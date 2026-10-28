<?php

use App\Models\ChatTurn;
use App\Models\FaqArticle;
use App\Services\Llm\FakeLlmClient;
use App\Services\Llm\IntentClassification;
use App\Services\Llm\LlmClient;
use Database\Seeders\FaqArticleSeeder;

beforeEach(function (): void {
    $this->seed(FaqArticleSeeder::class);
});

it('routes refund requests to the refund handler and asks for an order id', function (): void {
    $this->assertInstanceOf(FakeLlmClient::class, app(LlmClient::class));

    $response = $this->postJson('/chat', ['message' => 'I want a refund']);

    $response->assertOk()
        ->assertJsonPath('bot.intent', 'refund')
        ->assertJsonPath('bot.handler', 'refund')
        ->assertJsonPath('bot.text', 'I can help with a refund request. What is your order ID?');

    expect(ChatTurn::query()->where('role', 'user')->firstOrFail()->intent)->toBe('refund')
        ->and(ChatTurn::query()->where('role', 'bot')->firstOrFail()->intentHits()->firstOrFail()->confidence)->toBe(0.96);
});

it('routes password questions to the FAQ corpus answer', function (): void {
    expect(FaqArticle::query()->count())->toBe(8);

    $this->postJson('/chat', ['message' => 'how do I reset my password'])
        ->assertOk()
        ->assertJsonPath('bot.intent', 'faq')
        ->assertJsonPath('bot.handler', 'faq')
        ->assertJsonPath('bot.text', 'Select “Forgot password” on the sign-in page. We’ll email you a secure reset link that expires after 30 minutes.');
});

it('accepts a guest message and defaults an unknown request to handoff', function (): void {
    $this->postJson('/chat', ['message' => 'Can someone help me?'])
        ->assertOk()
        ->assertJsonPath('bot.intent', 'handoff')
        ->assertJsonPath('bot.handler', 'handoff');
});

it('falls back to the local classifier when the configured LLM is unavailable', function (): void {
    $this->app->bind(LlmClient::class, fn () => new class implements LlmClient
    {
        public function classify(string $message): IntentClassification
        {
            throw new RuntimeException('Provider unavailable');
        }
    });

    $this->postJson('/chat', ['message' => 'I need a refund'])
        ->assertOk()
        ->assertJsonPath('bot.intent', 'refund');
});
