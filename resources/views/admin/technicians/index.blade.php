<x-layouts.admin title="Technicians">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><h2 class="text-2xl font-bold tracking-tight text-navy">Technicians</h2><p class="mt-1 text-muted">Manage your team and their verification status.</p></div>
        <x-button :href="route('admin.technicians.create')"><x-icon name="plus" class="size-4" /> Add Technician</x-button>
    </div>

    <x-card :padding="false" class="mt-6 overflow-hidden">
        @if ($technicians->count())
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Technicians</caption>
                    <thead class="border-b border-line bg-slate-50 text-xs font-semibold text-muted">
                        <tr>@foreach (['Technician', 'Specialization', 'Contact', 'Active jobs', 'Verification', 'Actions'] as $c)<th scope="col" class="px-4 py-3 first:pl-6 last:pr-6">{{ $c }}</th>@endforeach</tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($technicians as $t)
                            <tr class="hover:bg-slate-50">
                                <th scope="row" class="py-4 pl-6 pr-4 font-semibold text-navy">
                                    <span class="flex items-center gap-3"><span class="grid size-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand to-lavender text-xs font-semibold text-white" aria-hidden="true">{{ collect(explode(' ', $t->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}</span>{{ $t->name }}</span>
                                </th>
                                <td class="px-4 py-4 text-slate-700">{{ $t->specialization }}</td>
                                <td class="px-4 py-4 text-slate-700"><p>{{ $t->phone }}</p><p class="text-xs text-muted">{{ $t->email }}</p></td>
                                <td class="px-4 py-4 text-slate-700">{{ $t->active_jobs }}</td>
                                <td class="px-4 py-4">
                                    @if ($t->is_verified)<span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-800 ring-1 ring-inset ring-green-200"><span class="size-1.5 rounded-full bg-success" aria-hidden="true"></span>Verified</span>
                                    @else<span class="inline-flex items-center gap-1.5 rounded-full bg-yellow-50 px-2.5 py-1 text-xs font-semibold text-yellow-800 ring-1 ring-inset ring-yellow-200"><span class="size-1.5 rounded-full bg-warning" aria-hidden="true"></span>Unverified</span>@endif
                                </td>
                                <td class="py-4 pl-4 pr-6">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.technicians.edit', $t->id) }}" class="inline-flex items-center gap-1 rounded font-semibold text-brand hover:underline"><x-icon name="pencil" class="size-4" />Edit<span class="sr-only"> {{ $t->name }}</span></a>
                                        <form method="POST" action="{{ route('admin.technicians.destroy', $t->id) }}" onsubmit="return confirm(@js('Delete '.$t->name.'? Their finished jobs stay in the history.'));">@csrf @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 rounded font-semibold text-red-600 hover:underline"><x-icon name="trash" class="size-4" />Delete<span class="sr-only"> {{ $t->name }}</span></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <ul class="divide-y divide-line md:hidden">
                @foreach ($technicians as $t)
                    <li class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0"><p class="font-semibold text-navy">{{ $t->name }}</p><p class="text-sm text-muted">{{ $t->specialization }}</p></div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $t->is_verified ? 'bg-green-50 text-green-800 ring-green-200' : 'bg-yellow-50 text-yellow-800 ring-yellow-200' }}">{{ $t->is_verified ? 'Verified' : 'Unverified' }}</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-700">{{ $t->phone }} &middot; {{ $t->active_jobs }} active</p>
                        <div class="mt-3 flex items-center gap-4 text-sm">
                            <a href="{{ route('admin.technicians.edit', $t->id) }}" class="rounded font-semibold text-brand hover:underline">Edit<span class="sr-only"> {{ $t->name }}</span></a>
                            <form method="POST" action="{{ route('admin.technicians.destroy', $t->id) }}" onsubmit="return confirm(@js('Delete '.$t->name.'? Their finished jobs stay in the history.'));">@csrf @method('DELETE')<button type="submit" class="rounded font-semibold text-red-600 hover:underline">Delete<span class="sr-only"> {{ $t->name }}</span></button></form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <x-empty-state icon="wrench" title="No technicians yet" description="Add your real technicians here, then assign them to customer requests.">
                <x-button :href="route('admin.technicians.create')">Add Technician</x-button>
            </x-empty-state>
        @endif
    </x-card>
</x-layouts.admin>
