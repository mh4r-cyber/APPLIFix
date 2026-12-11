<x-layouts.app title="My Requests">
    @php
        $statuses = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'declined' => 'Declined', 'cancelled' => 'Cancelled'];
        $filtered = filled(request('q')) || filled(request('status'));
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-navy">My Requests</h2>
            <p class="mt-1 text-muted">Every repair, installation and service you have booked.</p>
        </div>
        <x-button :href="route('requests.create')"><x-icon name="plus" class="size-4" /> New Request</x-button>
    </div>

    <form method="GET" action="{{ route('requests.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-end" role="search">
        <div class="flex-1">
            <label for="q" class="mb-1.5 block text-sm font-medium text-navy">Search</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-muted" />
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Request number, appliance, brand or service"
                       class="block w-full rounded-xl border border-line bg-white py-2.5 pl-10 pr-3.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-brand focus:outline-2 focus:outline-brand">
            </div>
        </div>
        <div class="sm:w-48">
            <label for="status" class="mb-1.5 block text-sm font-medium text-navy">Status</label>
            <select id="status" name="status" class="block w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-brand focus:outline-2 focus:outline-brand">
                <option value="">All statuses</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <x-button type="submit">Search</x-button>
            @if ($filtered)<x-button variant="secondary" :href="route('requests.index')">Clear</x-button>@endif
        </div>
    </form>

    <x-card :padding="false" class="mt-6 overflow-hidden">
        @if ($requests->count())
            {{-- Desktop table --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Your service requests</caption>
                    <thead class="border-b border-line bg-slate-50 text-xs font-semibold text-muted">
                        <tr>
                            @foreach (['Request', 'Appliance', 'Service', 'Requested Date', 'Schedule', 'Status', 'Action'] as $col)
                                <th scope="col" class="px-5 py-3 first:pl-6 last:pr-6">{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($requests as $r)
                            <tr class="hover:bg-slate-50">
                                <th scope="row" class="whitespace-nowrap py-4 pl-6 pr-5 font-semibold text-navy">{{ $r->number }}</th>
                                <td class="px-5 py-4"><p class="font-medium text-slate-800">{{ $r->appliance_type }}</p><p class="text-xs text-muted">{{ $r->brand_model }}</p></td>
                                <td class="px-5 py-4 text-slate-700">{{ $r->service_type }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $r->created_at->format('M d, Y') }}</td>
                                <td class="px-5 py-4 text-slate-700"><p class="whitespace-nowrap">{{ $r->preferred_date->format('M d, Y') }}</p><p class="text-xs text-muted">{{ $r->preferred_time }}</p></td>
                                <td class="px-5 py-4"><x-status-badge :status="$r->status" /></td>
                                <td class="py-4 pl-5 pr-6">
                                    <a href="{{ route('requests.show', $r->id) }}" class="rounded font-semibold text-brand hover:underline">View<span class="sr-only"> {{ $r->number }}</span></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <ul class="divide-y divide-line md:hidden">
                @foreach ($requests as $r)
                    <li class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-navy">{{ $r->number }}</p>
                                <p class="mt-0.5 truncate font-medium text-slate-800">{{ $r->appliance_type }}</p>
                                <p class="truncate text-xs text-muted">{{ $r->brand_model }}</p>
                            </div>
                            <x-status-badge :status="$r->status" />
                        </div>
                        <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                            <div><dt class="text-xs text-muted">Service</dt><dd class="text-slate-700">{{ $r->service_type }}</dd></div>
                            <div><dt class="text-xs text-muted">Requested</dt><dd class="text-slate-700">{{ $r->created_at->format('M d, Y') }}</dd></div>
                            <div class="col-span-2"><dt class="text-xs text-muted">Schedule</dt><dd class="text-slate-700">{{ $r->preferred_date->format('M d, Y') }}, {{ $r->preferred_time }}</dd></div>
                        </dl>
                        <a href="{{ route('requests.show', $r->id) }}" class="mt-3 inline-flex rounded font-semibold text-brand hover:underline">View details<span class="sr-only"> for {{ $r->number }}</span></a>
                    </li>
                @endforeach
            </ul>
        @else
            <x-empty-state icon="search" :title="$filtered ? 'No matching requests' : 'No requests yet'"
                           :description="$filtered ? 'Try a different search term or clear the status filter.' : 'Book your first repair to see it here.'">
                @if ($filtered)
                    <x-button variant="secondary" :href="route('requests.index')">Clear filters</x-button>
                @else
                    <x-button :href="route('requests.create')">New Request</x-button>
                @endif
            </x-empty-state>
        @endif
    </x-card>

    @if ($requests->hasPages())
        <div class="mt-6">{{ $requests->withQueryString()->links() }}</div>
    @endif
</x-layouts.app>
