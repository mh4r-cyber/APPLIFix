<x-layouts.admin title="Requests">
    @php
        $statuses = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'declined' => 'Declined', 'cancelled' => 'Cancelled'];
        $filtered = filled(request('q')) || filled(request('status')) || filled(request('technician'));
        $field = 'block w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-brand focus:outline-2 focus:outline-brand';
    @endphp

    <h2 class="text-2xl font-bold tracking-tight text-navy">Service requests</h2>
    <p class="mt-1 text-muted">Review, assign and update every customer request.</p>

    <form method="GET" action="{{ route('admin.requests.index') }}" role="search" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_11rem_13rem_auto] lg:items-end">
        <div class="sm:col-span-2 lg:col-span-1">
            <label for="q" class="mb-1.5 block text-sm font-medium text-navy">Search</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-muted" />
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Request number, customer, appliance or brand" class="{{ $field }} pl-10 placeholder:text-slate-400">
            </div>
        </div>
        <div>
            <label for="status" class="mb-1.5 block text-sm font-medium text-navy">Status</label>
            <select id="status" name="status" class="{{ $field }}">
                <option value="">All statuses</option>
                @foreach ($statuses as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <div>
            <label for="technician" class="mb-1.5 block text-sm font-medium text-navy">Technician</label>
            <select id="technician" name="technician" class="{{ $field }}">
                <option value="">All technicians</option>
                <option value="none" @selected(request('technician') === 'none')>Unassigned</option>
                @foreach ($technicians as $t)<option value="{{ $t->id }}" @selected((string) request('technician') === (string) $t->id)>{{ $t->name }}</option>@endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <x-button type="submit">Filter</x-button>
            @if ($filtered)<x-button variant="secondary" :href="route('admin.requests.index')">Clear</x-button>@endif
        </div>
    </form>

    <x-card :padding="false" class="mt-6 overflow-hidden">
        @if ($requests->count())
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">All service requests</caption>
                    <thead class="border-b border-line bg-slate-50 text-xs font-semibold text-muted">
                        <tr>@foreach (['Request', 'Customer', 'Appliance', 'Service', 'Schedule', 'Technician', 'Status', 'Action'] as $c)<th scope="col" class="px-4 py-3 first:pl-6 last:pr-6">{{ $c }}</th>@endforeach</tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($requests as $r)
                            <tr class="hover:bg-slate-50">
                                <th scope="row" class="whitespace-nowrap py-4 pl-6 pr-4 font-semibold text-navy">{{ $r->number }}</th>
                                <td class="px-4 py-4"><p class="font-medium text-slate-800">{{ $r->customer->name }}</p><p class="text-xs text-muted">{{ $r->customer->phone }}</p></td>
                                <td class="px-4 py-4"><p class="font-medium text-slate-800">{{ $r->appliance_type }}</p><p class="text-xs text-muted">{{ $r->brand_model }}</p></td>
                                <td class="px-4 py-4 text-slate-700">{{ $r->service_type }}</td>
                                <td class="px-4 py-4 text-slate-700"><p class="whitespace-nowrap">{{ $r->preferred_date->format('M d, Y') }}</p><p class="text-xs text-muted">{{ $r->preferred_time }}</p></td>
                                <td class="px-4 py-4">{!! $r->technician ? e($r->technician->name) : '<span class="text-muted">Unassigned</span>' !!}</td>
                                <td class="px-4 py-4"><x-status-badge :status="$r->status" /></td>
                                <td class="py-4 pl-4 pr-6">@include('admin.requests._actions', ['r' => $r, 'size' => 'sm', 'block' => false, 'manage' => true])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <ul class="divide-y divide-line md:hidden">
                @foreach ($requests as $r)
                    <li class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0"><p class="text-sm font-semibold text-navy">{{ $r->number }}</p><p class="truncate font-medium text-slate-800">{{ $r->appliance_type }}</p><p class="truncate text-xs text-muted">{{ $r->customer->name }}</p></div>
                            <x-status-badge :status="$r->status" />
                        </div>
                        <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                            <div><dt class="text-xs text-muted">Service</dt><dd class="text-slate-700">{{ $r->service_type }}</dd></div>
                            <div><dt class="text-xs text-muted">Technician</dt><dd class="text-slate-700">{{ $r->technician->name ?? 'Unassigned' }}</dd></div>
                            <div class="col-span-2"><dt class="text-xs text-muted">Schedule</dt><dd class="text-slate-700">{{ $r->preferred_date->format('M d, Y') }}, {{ $r->preferred_time }}</dd></div>
                        </dl>
                        <div class="mt-3">@include('admin.requests._actions', ['r' => $r, 'size' => 'md', 'block' => true, 'manage' => true])</div>
                    </li>
                @endforeach
            </ul>
        @else
            <x-empty-state icon="search" title="No matching requests" description="Try a different search term or clear the filters.">
                <x-button variant="secondary" :href="route('admin.requests.index')">Clear filters</x-button>
            </x-empty-state>
        @endif
    </x-card>

    @if ($requests->hasPages())<div class="mt-6">{{ $requests->withQueryString()->links() }}</div>@endif
</x-layouts.admin>
