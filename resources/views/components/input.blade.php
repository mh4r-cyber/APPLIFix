@props(['label', 'name', 'as' => 'input', 'type' => 'text', 'hint' => null, 'required' => false, 'value' => null, 'togglePassword' => false])
@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->implode(' ');
    $field = 'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand focus:outline-2 focus:outline-offset-0 focus:outline-brand '
        .($hasError ? 'border-red-500' : 'border-line');
    $canToggle = $togglePassword && $type === 'password';
    // Room on the right for the eye button. This must live in the SAME class
    // attribute as $field: a second class="" on the <input> is ignored by browsers.
    $attrs = $attributes->except(['id', 'rows'])->merge(['class' => $field.($canToggle ? ' pr-12' : '')]);
@endphp
<div @if ($canToggle) x-data="{ show: false }" @endif>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-navy">
        {{ $label }}
        @if ($required)<span class="text-red-600" aria-hidden="true">*</span>@endif
    </label>

    @if ($as === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $attributes->get('rows', 5) }}" @required($required) @if ($hasError) aria-invalid="true" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attrs }}>{{ old($name, $value) }}</textarea>
    @elseif ($as === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required) @if ($hasError) aria-invalid="true" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attrs }}>{{ $slot }}</select>
    @else
        <div class="relative">
            <input id="{{ $id }}" name="{{ $name }}" @if ($canToggle) type="password" x-bind:type="show ? 'text' : 'password'" @else type="{{ $type }}" @endif value="{{ $type === 'password' ? '' : old($name, $value) }}" @required($required) @if ($hasError) aria-invalid="true" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attrs }}>
            @if ($canToggle)
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-slate-500 hover:text-brand focus-visible:text-brand"
                        x-bind:aria-label="show ? 'Hide password' : 'Show password'" x-bind:aria-pressed="show.toString()">
                    <span x-show="!show"><x-icon name="eye" class="size-5" /></span>
                    <span x-show="show" style="display: none;"><x-icon name="eye-off" class="size-5" /></span>
                </button>
            @endif
        </div>
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif
    <x-form-error :messages="$errors->get($name)" id="{{ $id }}-error" />
</div>