# Harbor Desk — Intent Router Bot

Harbor Desk is a small support-chat demo that classifies each incoming message and dispatches it to a focused handler: a seeded FAQ corpus, billing, refunds, or a teammate handoff. The chat records the selected intent, confidence, and handler so the routing decision is visible and testable.

## Architecture

```mermaid
flowchart LR
    A[Guest message] --> B[IntentRouter]
    B --> C[LlmClient interface]
    C --> D{Classifier}
    D -->|GEMINI_API_KEY set| E[Gemini · 12s timeout]
    D -->|No key or provider failure| F[FakeLlmClient]
    E --> G[Validated intent]
    F --> G
    G --> H{Intent handler}
    H -->|faq| I[Rank seeded FAQ corpus]
    H -->|billing| J[Ask for invoice number]
    H -->|refund| K[Ask for order ID]
    H -->|handoff or unknown| L[Offer teammate handoff]
    I --> M[Persist turns + IntentHit]
    J --> M
    K --> M
    L --> M
    M --> N[Chat reply + visible intent chip]
```

`App\Services\Llm\LlmClient` isolates classification from the conversation flow. The default `FakeLlmClient` is deterministic and runs without network access or an API key. When `GEMINI_API_KEY` is configured, `GeminiLlmClient` requests structured JSON with a 12-second timeout; provider errors fall back to the local classifier. Unsupported model output is safely routed to handoff.

## Run locally (no API key required)

Requirements: PHP 8.3+, Composer, Node.js 22+, and npm.

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
```

In another terminal, start the Laravel server:

```bash
php artisan serve
```

Open <http://127.0.0.1:8000>. The demo is a guest chat—no account or demo credentials are needed. `php artisan migrate --seed` loads eight English Harbor Desk FAQ entries. With `GEMINI_API_KEY` empty, the app automatically uses its local classifier:

- Text containing “refund” → `refund`
- Text containing “invoice”, “billing”, or “charged” → `billing`
- Text containing “how do I” → `faq`
- Everything else → `handoff`

To opt into Gemini, set `GEMINI_API_KEY` in `.env` and optionally set `GEMINI_MODEL` (defaults to `gemini-2.5-flash`). The FAQ response remains grounded in the local corpus; the model classifies intent only.

## How the AI behavior is tested

Run the full checks:

```bash
composer test
```

Feature tests verify the important behavior end to end: “I want a refund” selects the refund handler and asks for an order ID; a password reset question routes to FAQ and retrieves the matching seeded answer; an unauthenticated guest POST succeeds; and an unavailable LLM falls back to the deterministic fake instead of breaking the chat. Tests assert the bound client and persisted intent/confidence data, not just response status.

## Data model

- `ChatTurn` stores each user or bot message, its session key, and nullable intent.
- `IntentHit` records the classification confidence and handler against the user turn.
- `FaqArticle` stores the eight English FAQ questions, answers, and retrieval keywords.

The demo uses SQLite by default and does not require Redis, real customer data, or payment processing.
