@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button'])
@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition-colors disabled:cursor-not-allowed disabled:opacity-60';
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];
    $styles = [
        'primary' => 'bg-brand text-white shadow-sm hover:bg-blue-700',
        'accent' => 'bg-cyan text-navy hover:bg-cyan-300',
        'secondary' => 'border border-line bg-white text-navy hover:bg-slate-50',
        'outline-light' => 'border border-white/30 text-white hover:bg-white/10',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'success' => 'bg-green-600 text-white hover:bg-green-700',
    ];
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($styles[$variant] ?? $styles['primary']);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
