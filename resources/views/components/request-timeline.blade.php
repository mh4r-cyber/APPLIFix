@props(['serviceRequest', 'customer' => false])
@php
    $r = $serviceRequest;
    $steps = ['pending' => 'Submitted', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed'];
    $closed = in_array($r->status, ['declined', 'cancelled'], true);
    $updates = collect($r->timeline)->keyBy('status');
    $currentIndex = array_search($r->status, array_keys($steps), true);
    $reason = $r->decline_reason ?: $r->timeline->last()?->note;
@endphp
<x-card>
    <h2 class="font-semibold text-navy">Status timeline</h2>

    @if ($closed)
        <div role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="flex items-center gap-2 font-semibold text-red-800">
                <x-icon name="x-circle" class="size-5 shrink-0" />
                {{ $r->status === 'declined' ? 'This request was declined' : 'This request was cancelled' }}
            </p>
            <p class="mt-2 text-sm font-medium text-red-900">Reason</p>
            <p class="mt-0.5 whitespace-pre-line text-sm leading-relaxed text-red-800">{{ $reason }}</p>
            @if ($customer)
                <div class="mt-4 flex flex-wrap gap-2">
                    <x-button size="sm" :href="route('requests.create')"><x-icon name="plus" class="size-4" /> Book again</x-button>
                    <x-button size="sm" variant="secondary" :href="route('support.index', ['ref' => $r->number])"><x-icon name="message-circle" class="size-4" /> Ask customer service</x-button>
                </div>
            @endif
        </div>

        <ol class="mt-6 space-y-5">
            @foreach ($r->timeline as $u)
                <li class="flex gap-4">
                    <span class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full {{ in_array($u->status, ['declined', 'cancelled'], true) ? 'bg-red-600 text-white' : 'bg-brand text-white' }}">
                        <x-icon :name="in_array($u->status, ['declined', 'cancelled'], true) ? 'x' : 'check'" class="size-4" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-3">
                            <x-status-badge :status="$u->status" />
                            <time datetime="{{ $u->at->toIso8601String() }}" class="text-xs text-muted">{{ $u->at->format('M d, Y, g:i A') }}</time>
                        </div>
                        <p class="mt-1 text-sm text-slate-600">{{ $u->note }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    @else
        <ol class="mt-5">
            @foreach ($steps as $key => $label)
                @php
                    $index = array_search($key, array_keys($steps), true);
                    $reached = $currentIndex !== false && $index <= $currentIndex;
                    $isCurrent = $index === $currentIndex;
                    $update = $updates->get($key);
                @endphp
                <li class="relative flex gap-4 pb-8 last:pb-0" @if ($isCurrent) aria-current="step" @endif>
                    @unless ($loop->last)
                        <span class="absolute left-[13px] top-7 h-[calc(100%-1.75rem)] w-0.5 {{ $currentIndex !== false && $index < $currentIndex ? 'bg-brand' : 'bg-line' }}" aria-hidden="true"></span>
                    @endunless
                    <span class="relative grid size-7 shrink-0 place-items-center rounded-full {{ $reached ? 'bg-brand text-white' : 'border-2 border-line bg-white' }} {{ $isCurrent ? 'ring-4 ring-blue-100' : '' }}">
                        @if ($reached)<x-icon name="check" class="size-4" />@endif
                    </span>
                    <div class="-mt-0.5 min-w-0 flex-1">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-3">
                            <p class="font-semibold {{ $reached ? 'text-navy' : 'text-muted' }}">{{ $label }}</p>
                            @if ($update)<time datetime="{{ $update->at->toIso8601String() }}" class="text-xs text-muted">{{ $update->at->format('M d, Y, g:i A') }}</time>@endif
                        </div>
                        <p class="mt-0.5 text-sm {{ $update ? 'text-slate-600' : 'text-muted' }}">{{ $update->note ?? 'Waiting for this step.' }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</x-card>
