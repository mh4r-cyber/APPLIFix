@props(['messages' => [], 'fetchUrl', 'sendUrl', 'prefill' => '', 'emptyText' => 'No messages yet.', 'placeholder' => 'Type your message…'])
<div x-data="chatThread({ messages: @js($messages), fetchUrl: @js($fetchUrl), sendUrl: @js($sendUrl), prefill: @js($prefill) })"
     class="flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-card">

    <div x-ref="log" class="h-[28rem] max-h-[60vh] space-y-3 overflow-y-auto bg-slate-50 p-4" role="log" aria-live="polite" aria-label="Conversation">
        <p x-cloak x-show="messages.length === 0" class="py-16 text-center text-sm text-muted">{{ $emptyText }}</p>

        <template x-for="(m, i) in messages" :key="m.id">
            <div>
                <p x-show="i === 0 || messages[i - 1].day !== m.day" class="my-2 text-center text-xs font-medium text-muted" x-text="m.day"></p>
                <div class="flex" :class="m.mine ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[80%] rounded-2xl px-3.5 py-2 shadow-sm"
                         :class="m.mine ? 'rounded-br-md bg-brand text-white' : 'rounded-bl-md border border-line bg-white text-slate-800'">
                        <p class="whitespace-pre-line break-words text-sm" x-text="m.body"></p>
                        <p class="mt-1 text-right text-[11px]" :class="m.mine ? 'text-blue-100' : 'text-muted'" x-text="m.at"></p>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <form @submit.prevent="send()" class="border-t border-line bg-white p-3">
        <p x-cloak x-show="error" x-text="error" class="mb-2 text-sm text-red-600" role="alert"></p>
        <div class="flex items-end gap-2">
            <label for="chat-body" class="sr-only">Your message</label>
            <textarea id="chat-body" x-ref="input" x-model="body" rows="2" maxlength="1000" placeholder="{{ $placeholder }}"
                      @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); send(); }"
                      class="block min-h-11 w-full resize-none rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand focus:outline-2 focus:outline-brand"></textarea>
            <x-button type="submit" ::disabled="sending || !body.trim()">
                <x-icon name="send" class="size-4" /><span class="sr-only sm:not-sr-only">Send</span>
            </x-button>
        </div>
        <p class="mt-1.5 text-xs text-muted">Press Enter to send, Shift + Enter for a new line.</p>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chatThread', (cfg) => ({
            messages: cfg.messages,
            body: cfg.prefill || '',
            sending: false,
            error: '',

            init() {
                this.$nextTick(() => {
                    this.scrollDown();
                    if (cfg.prefill && this.$refs.input) {
                        this.$refs.input.focus();
                        this.$refs.input.setSelectionRange(this.body.length, this.body.length);
                    }
                });
                setInterval(() => this.poll(), 4000);
                document.addEventListener('visibilitychange', () => { if (!document.hidden) this.poll(); });
            },

            lastId() {
                return this.messages.length ? this.messages[this.messages.length - 1].id : 0;
            },

            async poll() {
                if (document.hidden) return;
                try {
                    const res = await fetch(cfg.fetchUrl + '?after=' + this.lastId(), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    this.append(data.messages || []);
                } catch (e) { /* offline: try again on the next tick */ }
            },

            append(list) {
                const known = new Set(this.messages.map((m) => m.id));
                const fresh = list.filter((m) => !known.has(m.id));
                if (!fresh.length) return;
                this.messages.push(...fresh);
                this.$nextTick(() => this.scrollDown());
            },

            async send() {
                const text = this.body.trim();
                if (!text || this.sending) return;
                this.sending = true;
                this.error = '';
                try {
                    const res = await fetch(cfg.sendUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ body: text }),
                    });
                    if (!res.ok) {
                        const data = await res.json().catch(() => ({}));
                        this.error = data.message || 'Your message could not be sent. Please try again.';
                        return;
                    }
                    const data = await res.json();
                    this.append([data.message]);
                    this.body = '';
                } catch (e) {
                    this.error = 'No connection. Please check your internet and try again.';
                } finally {
                    this.sending = false;
                }
            },

            scrollDown() {
                const el = this.$refs.log;
                if (el) el.scrollTop = el.scrollHeight;
            },
        }));
    });
</script>
