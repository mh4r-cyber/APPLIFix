<x-layouts.admin title="Add Technician">
    <div class="max-w-2xl">
        <a href="{{ route('admin.technicians.index') }}" class="inline-flex items-center gap-1 rounded text-sm font-medium text-brand hover:underline"><x-icon name="chevron-right" class="size-4 rotate-180" /> Back to technicians</a>
        <h2 class="mt-4 text-2xl font-bold tracking-tight text-navy">Add Technician</h2>
        <p class="mt-1 text-muted">Fields marked * are required.</p>
        <x-card class="mt-6">@include('admin.technicians._form', ['technician' => null, 'action' => route('admin.technicians.store')])</x-card>
    </div>
</x-layouts.admin>
