<x-layouts.admin title="Dashboard">
    @php
        $cards = [
            ['Total requests', $stats['total'], 'clipboard-list', 'bg-slate-100 text-navy'],
            ['Pending', $stats['pending'], 'clock', 'bg-yellow-50 text-yellow-700'],
            ['In Progress', $stats['in_progress'], 'wrench', 'bg-blue-50 text-brand'],
            ['Completed', $stats['completed'], 'check-circle', 'bg-green-50 text-green-700'],
        ];
        $maxJobs = max(1, $workload->max('active_jobs'));
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-navy sm:text-3xl">Operations overview</h2>
            <p class="mt-1 text-muted">{{ now()->format('l, F j, Y') }}</p>
        </div>
        <x-button :href="route('admin.requests.index', ['status' => 'pending'])">Review pending requests</x-button>
    </div>

    <dl class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $value, $icon, $tone])
            <x-card class="flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-xl {{ $tone }}"><x-icon :name="$icon" class="size-6" /></span>
                <div><dd class="text-3xl font-bold leading-none text-navy">{{ $value }}</dd><dt class="mt-1 text-sm text-muted">{{ $label }}</dt></div>
            </x-card>
        @endforeach
    </dl>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <x-card :padding="false" class="lg:col-span-2">
            <div class="flex items-center justify-between border-b border-line px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-navy">Needs attention <span class="ml-1 text-sm font-normal text-muted">Pending requests</span></h2>
                <a href="{{ route('admin.requests.index') }}" class="rounded text-sm font-medium text-brand hover:underline">All requests</a>
            </div>
            @forelse ($attention as $r)
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-line px-5 py-4 last:border-b-0 sm:px-6">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-navy">{{ $r->appliance_type }} <span class="font-normal text-muted">&middot; {{ $r->brand_model }}</span></p>
                        <p class="mt-0.5 text-sm text-muted">{{ $r->number }} &middot; {{ $r->customer->name }} &middot; {{ $r->created_at->diffForHumans() }}</p>
                    </div>
                    <x-status-badge :status="$r->status" />
                    @include('admin.requests._actions', ['r' => $r, 'size' => 'sm', 'block' => false, 'manage' => true])
                </div>
            @empty
                <x-empty-state icon="check-circle" title="All caught up" description="There are no pending requests right now." />
            @endforelse
        </x-card>

        <div class="space-y-6">
            <x-card>
                <h2 class="font-semibold text-navy">Upcoming appointments</h2>
                <ul class="mt-4 space-y-4">
                    @forelse ($upcoming as $a)
                        <li class="flex gap-3">
                            <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-lavender to-brand text-center text-white">
                                <div><p class="text-[10px] font-medium leading-none">{{ $a->start->format('M') }}</p><p class="text-lg font-bold leading-tight">{{ $a->start->format('d') }}</p></div>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-navy">{{ $a->request->appliance_type }} &middot; {{ $a->request->customer->name }}</p>
                                <p class="text-xs text-muted">{{ $a->start->format('g:i A') }} &middot; {{ $a->technician->name }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-muted">No upcoming appointments.</li>
                    @endforelse
                </ul>
                <a href="{{ route('admin.appointments.index') }}" class="mt-4 inline-block rounded text-sm font-medium text-brand hover:underline">View all appointments</a>
            </x-card>

            <x-card>
                <h2 class="font-semibold text-navy">Technician workload</h2>
                <ul class="mt-4 space-y-4">
                    @foreach ($workload as $t)
                        <li>
                            <div class="flex items-center justify-between text-sm"><span class="truncate font-medium text-slate-800">{{ $t->name }}</span><span class="text-muted">{{ $t->active_jobs }} active</span></div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ $t->active_jobs }} active jobs">
                                <div class="h-full rounded-full bg-gradient-to-r from-brand to-cyan" style="width: {{ round($t->active_jobs / $maxJobs * 100) }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-card>
        </div>
    </div>
</x-layouts.admin>
