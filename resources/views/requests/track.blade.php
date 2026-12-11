<x-layouts.app title="Track Request">
    <div class="max-w-2xl">
        <h2 class="text-2xl font-bold tracking-tight text-navy">Track a Request</h2>
        <p class="mt-1 text-muted">Enter a request number to see its status and timeline.</p>

        <x-card class="mt-6">
            <form method="GET" action="{{ route('requests.track') }}" class="flex flex-col gap-3 sm:flex-row sm:items-start" role="search">
                <div class="flex-1">
                    <x-input label="Request number" name="number" required placeholder="SR-2026-048 or just 48" :value="request('number')" />
                </div>
                <x-button type="submit" class="sm:mt-7"><x-icon name="search" class="size-4" /> Track</x-button>
            </form>
        </x-card>

        <h3 class="mt-8 font-semibold text-navy">Your active requests</h3>
        <ul class="mt-3 space-y-3">
            @forelse ($active as $r)
                @php
                    $order = ['pending' => 1, 'confirmed' => 2, 'in_progress' => 3];
                    $stage = $order[$r->status] ?? 1;
                    $latest = $r->timeline->last();
                @endphp
                <li>
                    <a href="{{ route('requests.show', $r->id) }}" class="block rounded-2xl border border-line bg-white p-4 shadow-card hover:border-blue-300">
                        <div class="flex items-center gap-4">
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium text-navy">{{ $r->appliance_type }} <span class="font-normal text-muted">&middot; {{ $r->brand_model }}</span></p>
                                <p class="text-sm text-muted">{{ $r->number }}@if ($r->technician) &middot; {{ $r->technician->name }}@endif</p>
                            </div>
                            <x-status-badge :status="$r->status" />
                            <x-icon name="chevron-right" class="size-4 shrink-0 text-muted" />
                        </div>
                        <div class="mt-3 flex gap-1.5" role="img" aria-label="Step {{ $stage }} of 4">
                            @foreach (range(1, 4) as $n)
                                <span class="h-1.5 flex-1 rounded-full {{ $n <= $stage ? 'bg-brand' : 'bg-line' }}"></span>
                            @endforeach
                        </div>
                        @if ($latest)
                            <p class="mt-2 text-sm text-slate-600">{{ $latest->note }} <span class="text-xs text-muted">&middot; {{ $latest->at->diffForHumans() }}</span></p>
                        @endif
                    </a>
                </li>
            @empty
                <li><x-card><x-empty-state icon="check-circle" title="Nothing in progress" description="You have no open requests. Completed, declined and cancelled ones are under My Requests." class="py-6" /></x-card></li>
            @endforelse
        </ul>
    </div>
</x-layouts.app>
