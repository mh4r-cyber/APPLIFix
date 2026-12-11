@props(['status'])
@php
    $map = [
        'pending' => ['Pending', 'bg-yellow-50 text-yellow-800 ring-yellow-200', 'bg-warning'],
        'confirmed' => ['Confirmed', 'bg-violet-50 text-violet-800 ring-violet-200', 'bg-lavender'],
        'in_progress' => ['In Progress', 'bg-blue-50 text-blue-800 ring-blue-200', 'bg-brand'],
        'completed' => ['Completed', 'bg-green-50 text-green-800 ring-green-200', 'bg-success'],
        'scheduled' => ['Scheduled', 'bg-blue-50 text-blue-800 ring-blue-200', 'bg-brand'],
        'declined' => ['Declined', 'bg-red-50 text-red-800 ring-red-200', 'bg-red-500'],
        'cancelled' => ['Cancelled', 'bg-slate-100 text-slate-700 ring-slate-200', 'bg-slate-400'],
    ];
    [$label, $tone, $dot] = $map[$status] ?? [str($status)->replace('_', ' ')->headline(), 'bg-slate-100 text-slate-700 ring-slate-200', 'bg-slate-400'];
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', $tone]) }}>
    <span class="size-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>{{ $label }}
</span>
