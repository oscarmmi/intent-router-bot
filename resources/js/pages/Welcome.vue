<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

type ChatTurn = {
    id: number | string;
    role: 'user' | 'bot';
    text: string;
    intent?: string | null;
    handler?: string | null;
    confidence?: number;
};

const props = defineProps<{
    sessionKey: string;
    initialTurns: ChatTurn[];
    provider: string;
}>();

const turns = ref<ChatTurn[]>(props.initialTurns);
const message = ref('');
const sending = ref(false);
const error = ref('');
const transcript = ref<HTMLElement | null>(null);
const suggestions = [
    'How do I reset my password?',
    'I want a refund',
    'Where can I find my invoice?',
];

async function sendMessage(text = message.value): Promise<void> {
    const content = text.trim();

    if (!content || sending.value) return;

    sending.value = true;
    error.value = '';
    message.value = '';

    try {
        const csrfToken = document.querySelector<HTMLMetaElement>(
            'meta[name="csrf-token"]',
        )?.content;
        const response = await fetch('/chat', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            },
            body: JSON.stringify({ message: content, session_key: props.sessionKey }),
        });

        if (!response.ok) {
            const result = await response.json().catch(() => ({}));
            throw new Error(
                result.message ?? 'We could not send that message. Please try again.',
            );
        }

        const result = (await response.json()) as {
            user: ChatTurn;
            bot: ChatTurn;
        };
        turns.value.push(result.user, result.bot);
        await nextTick();
        transcript.value?.scrollTo({
            top: transcript.value.scrollHeight,
            behavior: 'smooth',
        });
    } catch (cause) {
        message.value = content;
        error.value =
            cause instanceof Error
                ? cause.message
                : 'We could not send that message. Please try again.';
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <Head title="Harbor Desk — Support" />

    <main class="min-h-screen bg-[#f4f6f8] text-slate-900">
        <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-5 sm:px-6 lg:px-8">
            <header class="flex items-center justify-between border-b border-slate-200 pb-5">
                <a href="/" class="flex items-center gap-3" aria-label="Harbor Desk home">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-[#123d43] text-white shadow-sm">
                        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true">
                            <path d="M3 17.5 8.5 12l3.5 3.5L21 6.5M15 6.5h6v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span>
                        <span class="block text-sm font-semibold tracking-tight">Harbor Desk</span>
                        <span class="block text-xs text-slate-500">Customer support</span>
                    </span>
                </a>
                <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 shadow-sm">
                    <span class="size-2 rounded-full bg-emerald-500" />
                    {{ provider }} mode
                </div>
            </header>

            <section class="grid flex-1 items-center gap-8 py-8 lg:grid-cols-[minmax(0,1fr)_minmax(440px,520px)] lg:py-12">
                <div class="mx-auto max-w-xl lg:mx-0">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#d7e6e3] bg-[#eaf3f1] px-3 py-1.5 text-xs font-semibold text-[#285e5c]">
                        <span class="size-1.5 rounded-full bg-[#3c887d]" />
                        INTENT ROUTING DEMO
                    </div>
                    <h1 class="text-4xl font-semibold tracking-tight text-slate-950 sm:text-5xl sm:leading-[1.1]">
                        The right answer,
                        <span class="text-[#37786f]">right away.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-7 text-slate-600">
                        Harbor Desk understands what you need, then routes your message to a focused support handler. Try a FAQ, billing, or refund question.
                    </p>

                    <div class="mt-8 grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                        <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M8 10h8M8 14h5m7-2a8 8 0 1 1-3.2-6.4L21 4v5h-5l1.5-1.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </span>
                            <div><p class="text-sm font-semibold">Classify</p><p class="mt-1 text-xs leading-5 text-slate-500">Detect FAQ, billing, refund, or handoff intent.</p></div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M4 7h16M7 4v6m10-6v6M5 12h14v8H5z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </span>
                            <div><p class="text-sm font-semibold">Route</p><p class="mt-1 text-xs leading-5 text-slate-500">Send the request to the matching handler.</p></div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M5 12.5 9.2 17 19 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </span>
                            <div><p class="text-sm font-semibold">Respond</p><p class="mt-1 text-xs leading-5 text-slate-500">Return a useful answer with a traceable intent.</p></div>
                        </div>
                    </div>
                </div>

                <section class="flex h-[min(720px,calc(100vh-3rem))] min-h-[560px] flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_24px_70px_-40px_rgba(15,23,42,0.35)]" aria-label="Support chat">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="relative flex size-10 items-center justify-center rounded-full bg-[#eaf3f1] text-[#37786f]">
                                <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42M8.5 12a3.5 3.5 0 1 0 7 0 3.5 3.5 0 0 0-7 0Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                                <span class="absolute right-0 bottom-0 size-2.5 rounded-full border-2 border-white bg-emerald-500" />
                            </div>
                            <div><h2 class="text-sm font-semibold">Harbor support</h2><p class="mt-0.5 text-xs text-slate-500">Typically replies instantly</p></div>
                        </div>
                        <span class="rounded-md bg-slate-50 px-2 py-1 text-[10px] font-medium uppercase tracking-wider text-slate-500">AI demo</span>
                    </div>

                    <div ref="transcript" class="flex-1 space-y-5 overflow-y-auto bg-[#fbfcfd] px-5 py-6">
                        <div class="flex gap-3">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#eaf3f1] text-[#37786f]">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M8.5 12a3.5 3.5 0 1 0 7 0 3.5 3.5 0 0 0-7 0Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                            </span>
                            <div class="max-w-[88%]">
                                <div class="rounded-2xl rounded-tl-md border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-700 shadow-sm">
                                    Hi there! I’m the Harbor Desk assistant. What can I help you with today?
                                </div>
                                <p class="mt-1.5 pl-1 text-[10px] text-slate-400">HARBOR DESK · JUST NOW</p>
                            </div>
                        </div>

                        <div v-for="turn in turns" :key="turn.id" class="flex gap-3" :class="turn.role === 'user' ? 'justify-end' : ''">
                            <span v-if="turn.role === 'bot'" class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#eaf3f1] text-[#37786f]">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M8.5 12a3.5 3.5 0 1 0 7 0 3.5 3.5 0 0 0-7 0Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                            </span>
                            <div class="max-w-[88%]" :class="turn.role === 'user' ? 'order-first' : ''">
                                <div class="rounded-2xl px-4 py-3 text-sm leading-6" :class="turn.role === 'user' ? 'rounded-tr-md bg-[#123d43] text-white' : 'rounded-tl-md border border-slate-200 bg-white text-slate-700 shadow-sm'">
                                    {{ turn.text }}
                                </div>
                                <div v-if="turn.role === 'bot' && turn.intent" class="mt-2 flex flex-wrap items-center gap-1.5 pl-1">
                                    <span class="rounded-md border border-[#d7e6e3] bg-[#eaf3f1] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#285e5c]">{{ turn.intent }}</span>
                                    <span class="text-[10px] text-slate-400">via {{ turn.handler }} handler</span>
                                    <span v-if="turn.confidence" class="text-[10px] text-slate-400">· {{ Math.round(turn.confidence * 100) }}% confidence</span>
                                </div>
                            </div>
                            <span v-if="turn.role === 'user'" class="flex size-7 shrink-0 items-center justify-center rounded-full bg-slate-200 text-[10px] font-semibold text-slate-600">YOU</span>
                        </div>

                        <div v-if="sending" class="flex items-center gap-3 text-xs text-slate-400" role="status">
                            <span class="flex size-7 items-center justify-center rounded-full bg-[#eaf3f1] text-[#37786f]">···</span>
                            Classifying and routing your message…
                        </div>
                    </div>

                    <div class="border-t border-slate-100 bg-white p-4 sm:p-5">
                        <div v-if="turns.length === 0" class="mb-3 flex flex-wrap gap-2">
                            <button v-for="suggestion in suggestions" :key="suggestion" type="button" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs text-slate-600 transition hover:border-[#9dbfba] hover:bg-[#f5faf9]" @click="sendMessage(suggestion)">
                                {{ suggestion }}
                            </button>
                        </div>
                        <p v-if="error" class="mb-2 text-xs text-rose-600" role="alert">{{ error }}</p>
                        <form class="flex items-end gap-2 rounded-xl border border-slate-200 bg-white p-2 shadow-sm focus-within:border-[#79a7a0] focus-within:ring-2 focus-within:ring-[#dcebe8]" @submit.prevent="sendMessage()">
                            <label class="sr-only" for="message">Write a message</label>
                            <textarea id="message" v-model="message" rows="1" maxlength="2000" placeholder="Write a message…" class="max-h-28 min-h-10 flex-1 resize-y border-0 bg-transparent px-2 py-2 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-0" :disabled="sending" @keydown.enter.exact.prevent="sendMessage()" />
                            <button type="submit" :disabled="sending || !message.trim()" class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#123d43] text-white transition hover:bg-[#1d555a] disabled:cursor-not-allowed disabled:bg-slate-300" aria-label="Send message">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="m21 3-7.2 18-3.4-7.4L3 10.2 21 3Zm0 0L10.4 13.6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </button>
                        </form>
                        <p class="mt-2 text-center text-[10px] text-slate-400">Demo only · Don’t share sensitive or payment information</p>
                    </div>
                </section>
            </section>

            <footer class="flex flex-col gap-2 border-t border-slate-200 pt-4 text-[11px] text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>Harbor Desk · Intent-aware support, built for clarity.</p>
                <p>Powered by {{ provider }} · No real payments or customer data</p>
            </footer>
        </div>
    </main>
</template>
