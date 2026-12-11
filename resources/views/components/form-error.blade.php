@props(['messages' => []])
@if (! empty($messages))
    <ul {{ $attributes->class('mt-1.5 space-y-0.5 text-sm text-red-600') }} role="alert">
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-1.5">
                <x-icon name="alert-circle" class="mt-0.5 size-4 shrink-0" />
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
