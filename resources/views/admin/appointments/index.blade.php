<x-layouts.admin title="Appointments">
    @php
        $statuses = ['scheduled' => 'Scheduled', 'confirmed' => 'Confirmed', 'completed' => 'Completed'];
        $filtered = filled(request('status'));
    @endphp
    <h2 class="text-2xl font-bold tracking-tight text-navy">Appointments</h2>
    <p class="mt-1 text-muted">Every scheduled and completed visit.</p>

    <form method="GET" action="{{ route('admin.appointments.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="sm:w-56">
            <label for="status" class="mb-1.5 block text-sm font-medium text-navy">Status</label>
            <select id="status" name="status" class="block w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-brand focus:outline-2 focus:outline-brand">
                <option value="">All statuses</option>
                @foreach ($statuses as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <div class="flex gap-2"><x-button type="submit">Filter</x-button>@if ($filtered)<x-button variant="secondary" :href="route('admin.appointments.index')">Clear</x-button>@endif</div>
    </form>

    <x-card :padding="false" class="mt-6 overflow-hidden">
        @if ($appointments->count())
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Appointments</caption>
                    <thead class="border-b border-line bg-slate-50 text-xs font-semibold text-muted">
                        <tr>@foreach (['Date and time', 'Request', 'Customer', 'Technician', 'Status', 'Rating'] as $c)<th scope="col" class="px-4 py-3 first:pl-6 last:pr-6">{{ $c }}</th>@endforeach</tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($appointments as $a)
                            <tr class="hover:bg-slate-50">
                                <th scope="row" class="whitespace-nowrap py-4 pl-6 pr-4 font-semibold text-navy"><p>{{ $a->start->format('M d, Y') }}</p><p class="text-xs font-normal text-muted">{{ $a->start->format('g:i A') }} &ndash; {{ $a->end->format('g:i A') }}</p></th>
                                <td class="px-4 py-4"><a href="{{ route('admin.requests.show', $a->request->id) }}" class="rounded font-semibold text-brand hover:underline">{{ $a->request->number }}</a><p class="text-xs text-muted">{{ $a->request->appliance_type }} &middot; {{ $a->request->service_type }}</p></td>
                                <td class="px-4 py-4 text-slate-700">{{ $a->request->customer->name }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $a->technician->name }}</td>
                                <td class="px-4 py-4"><x-status-badge :status="$a->status" /></td>
                                <td class="py-4 pl-4 pr-6">
                                    @if ($a->rating)<span class="inline-flex items-center gap-1 font-medium text-slate-800"><x-icon name="star" class="size-4 fill-yellow-400 text-yellow-500" />{{ $a->rating }}/5</span>@if ($a->rating_comment)<p class="mt-1 max-w-xs text-xs text-slate-600">&ldquo;{{ $a->rating_comment }}&rdquo;</p>@endif@else<span class="text-muted">&mdash;</span>@endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <ul class="divide-y divide-line md:hidden">
                @foreach ($appointments as $a)
                    <li class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div><p class="font-semibold text-navy">{{ $a->start->format('M d, Y') }}</p><p class="text-xs text-muted">{{ $a->start->format('g:i A') }} &ndash; {{ $a->end->format('g:i A') }}</p></div>
                            <x-status-badge :status="$a->status" />
                        </div>
                        <p class="mt-2 text-sm text-slate-700">{{ $a->request->appliance_type }} &middot; {{ $a->request->customer->name }}</p>
                        <p class="text-sm text-muted">{{ $a->technician->name }}@if ($a->rating) &middot; {{ $a->rating }}/5 stars @endif</p>
                        @if ($a->rating_comment)<p class="mt-1 text-sm text-slate-600">&ldquo;{{ $a->rating_comment }}&rdquo;</p>@endif
                        <a href="{{ route('admin.requests.show', $a->request->id) }}" class="mt-2 inline-flex rounded text-sm font-semibold text-brand hover:underline">{{ $a->request->number }}</a>
                    </li>
                @endforeach
            </ul>
        @else
            <x-empty-state icon="calendar" title="No appointments found" description="Try clearing the status filter.">
                <x-button variant="secondary" :href="route('admin.appointments.index')">Clear filter</x-button>
            </x-empty-state>
        @endif
    </x-card>
</x-layouts.admin>
