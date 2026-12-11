@php
    $messages = collect(['success' => session('success'), 'status' => session('status'), 'error' => session('error')])->filter();
@endphp
@foreach ($messages as $type => $message)
    <div x-data="{ show: true }" x-show="show" role="{{ $type === 'error' ? 'alert' : 'status' }}"
         class="mb-5 flex items-start gap-3 rounded-xl border p-4 text-sm {{ $type === 'error' ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' }}">
        <x-icon :name="$type === 'error' ? 'alert-circle' : 'check-circle'" class="mt-0.5 size-5 shrink-0" />
        <p class="flex-1">{{ $message }}</p>
        <button type="button" @click="show = false" class="rounded-md p-0.5 hover:bg-black/5" aria-label="Dismiss message">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endforeach
