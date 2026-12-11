@props(['light' => false])
<span {{ $attributes->class('inline-flex items-center gap-2.5') }}>
    <span class="grid size-9 place-items-center rounded-[10px] bg-gradient-to-br from-brand to-cyan text-white shadow-sm">
        <x-icon name="wrench" class="size-5" />
    </span>
    <span class="text-lg font-bold tracking-tight {{ $light ? 'text-white' : 'text-navy' }}">APPLI<span class="{{ $light ? 'text-cyan' : 'text-brand' }}">Fix</span></span>
</span>
