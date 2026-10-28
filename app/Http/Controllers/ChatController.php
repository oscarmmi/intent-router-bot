<?php

namespace App\Http\Controllers;

use App\Models\ChatTurn;
use App\Services\Chat\IntentRouter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ChatController extends Controller
{
    public function index(Request $request): Response
    {
        $sessionKey = $request->session()->get('chat_session_key');

        if (! is_string($sessionKey)) {
            $sessionKey = (string) Str::uuid();
            $request->session()->put('chat_session_key', $sessionKey);
        }

        $turns = ChatTurn::query()
            ->where('session_key', $sessionKey)
            ->with('intentHits')
            ->oldest()
            ->get()
            ->map(fn (ChatTurn $turn): array => [
                'id' => $turn->id,
                'role' => $turn->role,
                'text' => $turn->text,
                'intent' => $turn->intent,
                'handler' => $turn->intentHits->first()?->handler,
            ]);

        return Inertia::render('Welcome', [
            'sessionKey' => $sessionKey,
            'initialTurns' => $turns,
            'provider' => filled(config('services.gemini.key')) ? 'Gemini' : 'Local demo',
        ]);
    }

    public function store(Request $request, IntentRouter $router): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_key' => ['nullable', 'string', 'max:100'],
        ]);
        $sessionKey = $validated['session_key']
            ?? $request->session()->get('chat_session_key')
            ?? (string) Str::uuid();
        $request->session()->put('chat_session_key', $sessionKey);

        $result = $router->respond($sessionKey, $validated['message']);

        return response()->json([
            'user' => [
                'id' => $result['user']->id,
                'role' => $result['user']->role,
                'text' => $result['user']->text,
            ],
            'bot' => [
                'id' => $result['bot']->id,
                'role' => $result['bot']->role,
                'text' => $result['bot']->text,
                'intent' => $result['bot']->intent,
                'handler' => $result['handler'],
                'confidence' => $result['confidence'],
            ],
        ]);
    }
}
