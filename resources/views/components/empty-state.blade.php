@props(['icon' => 'clipboard-list', 'title', 'description' => null])
<div {{ $attributes->class('flex flex-col items-center px-6 py-12 text-center') }}>
    <span class="grid size-12 place-items-center rounded-2xl bg-blue-50 text-brand">
        <x-icon :name="$icon" class="size-6" />
    </span>
    <h3 class="mt-4 text-base font-semibold text-navy">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-muted">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
