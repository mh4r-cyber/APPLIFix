@php $specializations = ['Refrigeration and cooling', 'Laundry appliances', 'Heating and air conditioning', 'Ovens and ranges', 'General appliances']; @endphp
<form method="POST" action="{{ $action }}" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
    @csrf
    @if ($technician) @method('PUT') @endif

    <x-input label="Full name" name="name" required :value="$technician->name ?? null" autocomplete="off" />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-input label="Phone" name="phone" type="tel" required :value="$technician->phone ?? null" placeholder="+63 917 000 0000" />
        <x-input label="Email" name="email" type="email" required :value="$technician->email ?? null" />
    </div>
    <x-input as="select" label="Specialization" name="specialization" required>
        <option value="">Select a specialization</option>
        @foreach ($specializations as $s)<option value="{{ $s }}" @selected(old('specialization', $technician->specialization ?? null) === $s)>{{ $s }}</option>@endforeach
    </x-input>
    <label class="flex items-start gap-3 rounded-xl border border-line p-4">
        <input type="checkbox" name="is_verified" value="1" class="mt-0.5 size-4 rounded border-slate-300 text-brand" @checked(old('is_verified', $technician->is_verified ?? false))>
        <span><span class="block text-sm font-semibold text-navy">Verified technician</span><span class="block text-xs text-muted">Customers see a verified badge, and only verified technicians can be assigned to requests.</span></span>
    </label>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <x-button variant="secondary" :href="route('admin.technicians.index')">Cancel</x-button>
        <x-button type="submit" ::disabled="submitting"><span x-text="submitting ? 'Saving…' : '{{ $technician ? 'Save changes' : 'Add technician' }}'">{{ $technician ? 'Save changes' : 'Add technician' }}</span></x-button>
    </div>
</form>
