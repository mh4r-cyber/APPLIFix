@php
    $size = $size ?? 'sm';
    $block = $block ?? false;
    $manage = $manage ?? true;
    $fill = $block ? 'w-full' : '';
@endphp
<div class="flex flex-wrap items-center gap-2 {{ $block ? 'w-full' : '' }}">
    @if ($r->status === 'pending')
        <form method="POST" action="{{ route('admin.requests.confirm', $r->id) }}" class="{{ $block ? 'flex-1' : 'inline-flex' }}" onsubmit="return confirm('Confirm request {{ $r->number }}?');">
            @csrf @method('PATCH')
            <x-button type="submit" :size="$size" variant="success" class="{{ $fill }}"><x-icon name="check" class="size-4" /> Confirm</x-button>
        </form>
        @include('admin.requests._decline', ['r' => $r, 'size' => $size, 'block' => $block])
    @elseif ($r->status === 'confirmed')
        @if ($r->technician_id)
            <form method="POST" action="{{ route('admin.requests.status', $r->id) }}" class="{{ $block ? 'flex-1' : 'inline-flex' }}" onsubmit="return confirm('Mark {{ $r->number }} as in progress?');">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="in_progress">
                <input type="hidden" name="note" value="{{ \App\Models\ServiceRequest::STATUS_NOTES['in_progress'] }}">
                <x-button type="submit" :size="$size" class="{{ $fill }}"><x-icon name="play" class="size-4" /> Start work</x-button>
            </form>
        @else
            <x-button :size="$size" variant="secondary" :href="route('admin.requests.show', $r->id)" class="{{ $fill }}"><x-icon name="wrench" class="size-4" /> Assign technician</x-button>
        @endif
    @elseif ($r->status === 'in_progress')
        <form method="POST" action="{{ route('admin.requests.status', $r->id) }}" class="{{ $block ? 'flex-1' : 'inline-flex' }}" onsubmit="return confirm('Mark {{ $r->number }} as completed?');">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="completed">
            <input type="hidden" name="note" value="{{ \App\Models\ServiceRequest::STATUS_NOTES['completed'] }}">
            <x-button type="submit" :size="$size" variant="success" class="{{ $fill }}"><x-icon name="check-circle" class="size-4" /> Mark completed</x-button>
        </form>
    @endif

    @if ($manage)
        <a href="{{ route('admin.requests.show', $r->id) }}" class="rounded px-1 text-sm font-semibold text-brand hover:underline">Manage<span class="sr-only"> {{ $r->number }}</span></a>
    @endif
</div>
