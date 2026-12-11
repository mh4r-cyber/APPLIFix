<x-layouts.admin title="Support Chat">
    <h2 class="text-2xl font-bold tracking-tight text-navy">Support chat</h2>
    <p class="mt-1 text-muted">Conversations with customers. The newest conversations are first, and unread ones carry a badge. To start a new chat, open <a href="{{ route('admin.users.index') }}" class="rounded font-medium text-brand hover:underline">Users</a> and choose Message.</p>

    <x-card :padding="false" class="mt-6 overflow-hidden">
        @forelse ($threads as $t)
            @php $last = $t->latestChatMessage; @endphp
            <a href="{{ route('admin.support.show', $t->id) }}" class="flex items-center gap-4 border-b border-line px-5 py-4 last:border-b-0 hover:bg-slate-50 sm:px-6">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand to-lavender text-sm font-semibold text-white" aria-hidden="true">{{ collect(explode(' ', $t->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}</span>
                <div class="min-w-0 flex-1">
                    <div class="flex items-baseline justify-between gap-3">
                        <p class="truncate font-semibold text-navy">{{ $t->name }}</p>
                        @if ($last)<time datetime="{{ $last->created_at->toIso8601String() }}" class="shrink-0 text-xs text-muted">{{ $last->created_at->diffForHumans(null, true, true) }}</time>@endif
                    </div>
                    <p class="truncate text-sm {{ $t->unread_count ? 'font-medium text-slate-800' : 'text-muted' }}">
                        @if ($last){{ $last->sender_id === $t->id ? '' : 'You: ' }}{{ $last->body }}@endif
                    </p>
                </div>
                @if ($t->unread_count)
                    <span class="grid min-w-6 place-items-center rounded-full bg-lavender px-2 py-0.5 text-xs font-bold text-white" aria-label="{{ $t->unread_count }} unread">{{ $t->unread_count }}</span>
                @endif
                <x-icon name="chevron-right" class="size-4 shrink-0 text-muted" />
            </a>
        @empty
            <x-empty-state icon="message-circle" title="No conversations yet" description="When a customer writes to customer service, the conversation shows up here.">
                <x-button variant="secondary" :href="route('admin.users.index')">Browse customers</x-button>
            </x-empty-state>
        @endforelse
    </x-card>
</x-layouts.admin>
