<x-layouts.app title="Customer Service">
    <div class="max-w-3xl">
        <h2 class="text-2xl font-bold tracking-tight text-navy">Customer Service</h2>
        <p class="mt-1 text-muted">Chat with our team about a request, a schedule or anything else. Replies appear here and a badge shows in the sidebar.</p>

        <div class="mt-6">
            <x-chat-thread :messages="$messages" :fetch-url="route('support.messages')" :send-url="route('support.store')" :prefill="$prefill"
                           empty-text="No messages yet. Say hello and tell us how we can help."
                           placeholder="Write your message to customer service…" />
        </div>

        <p class="mt-4 text-sm text-muted">Prefer to talk? Support is available every day, 8 AM to 8 PM:
            <a href="tel:+6328555010" class="rounded font-medium text-brand hover:underline">+63 2 8555 0100</a>.</p>
    </div>
</x-layouts.app>
