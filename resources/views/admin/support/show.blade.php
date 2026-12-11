<x-layouts.admin title="Chat with {{ $customer->name }}">
    <a href="{{ route('admin.support.index') }}" class="inline-flex items-center gap-1 rounded text-sm font-medium text-brand hover:underline">
        <x-icon name="chevron-right" class="size-4 rotate-180" /> Back to support chat
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <h2 class="text-2xl font-bold tracking-tight text-navy">{{ $customer->name }}</h2>
            <div class="mt-4">
                <x-chat-thread :messages="$messages" :fetch-url="route('admin.support.messages', $customer->id)" :send-url="route('admin.support.store', $customer->id)"
                               empty-text="No messages yet. Write the first one below."
                               placeholder="Reply to {{ $customer->name }}…" />
            </div>
        </div>

        <aside class="space-y-6" aria-label="Customer details">
            <x-card>
                <h2 class="font-semibold text-navy">Customer</h2>
                <div class="mt-3 grid gap-2">
                    <x-button variant="secondary" href="tel:{{ preg_replace('/\s+/', '', (string) $customer->phone) }}"><x-icon name="phone" class="size-4" /> {{ $customer->phone ?: 'No phone' }}</x-button>
                    <x-button variant="secondary" href="mailto:{{ $customer->email }}"><x-icon name="mail" class="size-4" /> {{ $customer->email }}</x-button>
                </div>
            </x-card>

            <x-card :padding="false">
                <h2 class="border-b border-line px-5 py-4 font-semibold text-navy">Recent requests</h2>
                @forelse ($recentRequests as $r)
                    <a href="{{ route('admin.requests.show', $r->id) }}" class="flex items-center gap-3 border-b border-line px-5 py-3 last:border-b-0 hover:bg-slate-50">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-navy">{{ $r->appliance_type }}</p>
                            <p class="text-xs text-muted">{{ $r->number }}</p>
                        </div>
                        <x-status-badge :status="$r->status" />
                    </a>
                @empty
                    <p class="px-5 py-4 text-sm text-muted">This customer has no requests yet.</p>
                @endforelse
            </x-card>
        </aside>
    </div>
</x-layouts.admin>
