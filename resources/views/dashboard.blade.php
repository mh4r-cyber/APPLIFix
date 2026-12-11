<x-layouts.app title="Dashboard">
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $cards = [
            ['Pending', 'pending', 'clock', 'bg-yellow-50 text-yellow-700'],
            ['Confirmed', 'confirmed', 'calendar', 'bg-violet-50 text-lavender'],
            ['In Progress', 'in_progress', 'wrench', 'bg-blue-50 text-brand'],
            ['Completed', 'completed', 'check-circle', 'bg-green-50 text-green-700'],
        ];
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-navy sm:text-3xl">{{ $greeting }}, {{ $authUser->name }}</h2>
            <p class="mt-1 text-muted">Here is where your appliance requests stand today.</p>
        </div>
        <x-button :href="route('requests.create')"><x-icon name="plus" class="size-4" /> New Service Request</x-button>
    </div>

    @foreach ($declined as $d)
        <div role="alert" class="mt-6 flex flex-col gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 sm:flex-row sm:items-start sm:p-5">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white text-red-600"><x-icon name="x-circle" class="size-5" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-red-900">{{ $d->number }} &middot; {{ $d->appliance_type }} was {{ $d->status === 'declined' ? 'declined' : 'cancelled' }}</p>
                <p class="mt-1 whitespace-pre-line text-sm text-red-800"><span class="font-medium">Reason:</span> {{ $d->decline_reason }}</p>
            </div>
            <x-button size="sm" variant="secondary" :href="route('requests.show', $d->id)">View details</x-button>
        </div>
    @endforeach

    <dl class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $key, $icon, $tone])
            <x-card class="flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-xl {{ $tone }}"><x-icon :name="$icon" class="size-6" /></span>
                <div>
                    <dd class="text-3xl font-bold leading-none text-navy">{{ $summary[$key] ?? 0 }}</dd>
                    <dt class="mt-1 text-sm text-muted">{{ $label }}</dt>
                </div>
            </x-card>
        @endforeach
    </dl>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <x-card :padding="false" class="lg:col-span-2">
            <div class="flex items-center justify-between border-b border-line px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-navy">Recent Requests</h2>
                <a href="{{ route('requests.index') }}" class="rounded text-sm font-medium text-brand hover:underline">View all</a>
            </div>
            @forelse ($recentRequests as $r)
                <a href="{{ route('requests.show', $r->id) }}" class="flex items-center gap-4 border-b border-line px-5 py-4 last:border-b-0 hover:bg-slate-50 sm:px-6">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-navy">{{ $r->appliance_type }} <span class="font-normal text-muted">&middot; {{ $r->brand_model }}</span></p>
                        <p class="mt-0.5 text-sm text-muted">{{ $r->number }} &middot; {{ $r->service_type }}</p>
                    </div>
                    <x-status-badge :status="$r->status" />
                    <x-icon name="chevron-right" class="size-4 shrink-0 text-muted" />
                </a>
            @empty
                <x-empty-state title="No requests yet" description="Book your first repair and it will show up here.">
                    <x-button :href="route('requests.create')">New Service Request</x-button>
                </x-empty-state>
            @endforelse
        </x-card>

        <div class="space-y-6">
            <x-card>
                <h2 class="font-semibold text-navy">Upcoming Appointment</h2>
                @if ($upcoming)
                    <div class="mt-4 flex gap-4">
                        <div class="grid size-16 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand to-cyan text-center text-white">
                            <div><p class="text-xs font-medium">{{ $upcoming->start->format('M') }}</p><p class="text-2xl font-bold leading-none">{{ $upcoming->start->format('d') }}</p></div>
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-medium text-navy">{{ $upcoming->request->appliance_type }}</p>
                            <p class="text-sm text-muted">{{ $upcoming->request->service_type }}</p>
                            <p class="mt-1 text-sm text-slate-700">{{ $upcoming->start->format('g:i A') }} &ndash; {{ $upcoming->end->format('g:i A') }}</p>
                            <p class="text-sm text-muted">{{ $upcoming->technician->name }}</p>
                        </div>
                    </div>
                    <a href="{{ route('appointments.index') }}" class="mt-4 inline-block rounded text-sm font-medium text-brand hover:underline">All appointments</a>
                @else
                    <x-empty-state icon="calendar" title="Nothing scheduled" description="Confirmed appointments appear here." class="py-8" />
                @endif
            </x-card>

            <div class="rounded-2xl bg-gradient-to-br from-navy to-blue-800 p-5 text-white shadow-card sm:p-6">
                <span class="grid size-10 place-items-center rounded-xl bg-white/10"><x-icon name="life-buoy" class="size-5" /></span>
                <h2 class="mt-3 font-semibold">Need help with a request?</h2>
                <p class="mt-1 text-sm text-blue-100">Our support team is available: {{ config('shop.hours') }}.</p>
                <x-button variant="accent" size="sm" class="mt-4" :href="route('support.index')"><x-icon name="message-circle" class="size-4" /> Chat with customer service</x-button>
                <div class="mt-4 space-y-2 text-sm">
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', config('shop.phone')) }}" class="flex items-center gap-2 rounded hover:underline"><x-icon name="phone" class="size-4 text-cyan" /> {{ config('shop.phone') }}</a>
                    <a href="mailto:{{ config('shop.email') }}" class="flex items-center gap-2 rounded hover:underline"><x-icon name="mail" class="size-4 text-cyan" /> {{ config('shop.email') }}</a>
                    <p class="flex items-center gap-2"><x-icon name="map-pin" class="size-4 text-cyan" /> {{ config('shop.address') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
