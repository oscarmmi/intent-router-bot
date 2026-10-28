Build Intent Router Bot in THIS folder: C:\xampp\htdocs\intent-router-bot

A recruiter-ready support chatbot that classifies intent then routes to a handler (FAQ, billing, human).

Laravel 13 + Vue 3 starter kit is already here if present. Reuse it. Do not create a second app inside NewPortfolio.

## Must satisfy

- Models: `ChatTurn` (session_key, role user|bot, text, intent nullable), `IntentHit` (chat_turn_id, intent, confidence, handler).
- Intents: `faq`, `billing`, `refund`, `handoff`. Unknown → handoff.
- `App\Services\Chat\IntentRouter` calls `App\Services\Llm\LlmClient` then dispatches:
  - faq → canned Harbor Desk answers from a small English corpus
  - billing → asks for invoice number
  - refund → asks for order id
  - handoff → "A teammate will take this"
- `FakeLlmClient` in tests and when no `GEMINI_API_KEY`. Fake maps keywords (invoice→billing, refund→refund, how do I→faq, else handoff). Optional Gemini when key is set. Timeout 12s. Never 500.
- Seed 8 canned FAQ rows.
- UI: chat transcript, intent chip on each bot turn, handler name.
- Pest: "I want a refund" routes refund; "how do I reset my password" routes faq with a corpus answer; FakeLlm bound; guest POST 200.
- README mermaid: Message → classify intent → handler → reply. How to run without API key.

## GitHub

- git config user.name "Oscar Munoz" / user.email "oscarxxi@gmail.com"
- Commit: feat: add intent router bot
- Public https://github.com/oscarmmi/intent-router-bot
- gh repo edit --description "Support chatbot that classifies intent and routes to FAQ, billing, or handoff (Laravel + Vue)." --add-topic laravel --add-topic vue --add-topic ai --add-topic chatbot --add-topic php
- Stop. Print the URL.

No Impeccable. No Redis. No real PHI.
