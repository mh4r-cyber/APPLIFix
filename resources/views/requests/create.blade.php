<x-layouts.app title="New Request">
    @php
        $appliances = ['Refrigerator', 'Washing Machine', 'Air Conditioner', 'Oven / Range', 'Dryer', 'Water Heater', 'Microwave'];
        $serviceTypes = [
            'repair' => ['Repair', 'wrench', 'Something is broken or not working properly.'],
            'installation' => ['Installation', 'zap', 'Set up a new appliance safely.'],
            'maintenance' => ['Preventive Maintenance', 'shield-check', 'Inspect and service to avoid breakdowns.'],
            'cleaning' => ['Cleaning', 'droplet', 'Deep clean for performance and hygiene.'],
        ];
        $methods = [
            'home' => ['Home Service', 'home', 'A technician visits your address.'],
            'walk_in' => ['Walk-in', 'map-pin', 'Bring the appliance to our service center.'],
        ];
        $slots = ['08:00 AM - 10:00 AM', '10:00 AM - 12:00 PM', '01:00 PM - 03:00 PM', '03:00 PM - 05:00 PM'];
        $attachmentErrors = collect($errors->get('attachments'))->merge(collect($errors->get('attachments.*'))->flatten())->all();
    @endphp

    <div class="max-w-3xl">
        <h2 class="text-2xl font-bold tracking-tight text-navy">New Service Request</h2>
        <p class="mt-1 text-muted">Tell us about the appliance and when you need us. Fields marked * are required.</p>

        @if ($errors->any())
            <div role="alert" class="mt-5 flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <x-icon name="alert-circle" class="mt-0.5 size-4 shrink-0" />
                <p>Your request was not submitted. Fix the {{ $errors->count() === 1 ? 'problem' : 'problems' }} highlighted below.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('requests.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6"
              x-data="serviceRequestForm({ method: @js(old('service_method', 'home')), lat: @js(old('latitude')), lng: @js(old('longitude')), address: @js(old('service_address', '')) })" @submit="submitting = true">
            @csrf

            <x-card>
                <h3 class="font-semibold text-navy">Appliance information</h3>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <x-input as="select" label="Appliance type" name="appliance_type" required>
                        <option value="">Select an appliance</option>
                        @foreach ($appliances as $a)
                            <option value="{{ $a }}" @selected(old('appliance_type') === $a)>{{ $a }}</option>
                        @endforeach
                    </x-input>
                    <x-input label="Brand / model" name="brand_model" required placeholder="e.g. Samsung RF28T5001SR" />
                    <div class="sm:col-span-2">
                        <x-input label="Serial number (optional)" name="serial_number" hint="Usually printed on a label inside the door or on the back." />
                    </div>
                </div>
            </x-card>

            <x-card>
                <fieldset>
                    <legend class="font-semibold text-navy">Service type <span class="text-red-600" aria-hidden="true">*</span></legend>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($serviceTypes as $value => [$label, $icon, $desc])
                            <label class="cursor-pointer">
                                <input type="radio" name="service_type" value="{{ $value }}" class="peer sr-only" @checked(old('service_type', 'repair') === $value) required>
                                <span class="flex h-full items-start gap-3 rounded-xl border border-line bg-white p-4 transition-colors hover:border-blue-300 peer-checked:border-brand peer-checked:bg-blue-50 peer-checked:ring-1 peer-checked:ring-brand peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-brand"><x-icon :name="$icon" class="size-5" /></span>
                                    <span><span class="block text-sm font-semibold text-navy">{{ $label }}</span><span class="mt-0.5 block text-xs text-muted">{{ $desc }}</span></span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <x-form-error :messages="$errors->get('service_type')" />
                </fieldset>

                <fieldset class="mt-6">
                    <legend class="font-semibold text-navy">Service method <span class="text-red-600" aria-hidden="true">*</span></legend>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($methods as $value => [$label, $icon, $desc])
                            <label class="cursor-pointer">
                                <input type="radio" name="service_method" value="{{ $value }}" class="peer sr-only" x-model="method" @checked(old('service_method', 'home') === $value) required>
                                <span class="flex h-full items-start gap-3 rounded-xl border border-line bg-white p-4 transition-colors hover:border-blue-300 peer-checked:border-brand peer-checked:bg-blue-50 peer-checked:ring-1 peer-checked:ring-brand peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-brand"><x-icon :name="$icon" class="size-5" /></span>
                                    <span><span class="block text-sm font-semibold text-navy">{{ $label }}</span><span class="mt-0.5 block text-xs text-muted">{{ $desc }}</span></span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <x-form-error :messages="$errors->get('service_method')" />
                </fieldset>

                {{-- Home service: where should the technician go? --}}
                <div x-cloak x-show="method === 'home'" class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/60 p-4 sm:p-5">
                    <div class="flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-white text-brand"><x-icon name="map-pin" class="size-5" /></span>
                        <div>
                            <h4 class="font-semibold text-navy">Service location <span class="text-red-600" aria-hidden="true">*</span></h4>
                            <p class="text-xs text-muted">Where should the technician go? Include the house number, street, barangay and city.</p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-4">
                        <x-input as="textarea" label="Complete address" name="service_address" rows="2" x-model="address" x-bind:required="method === 'home'"
                                 placeholder="e.g. 123 Rizal St., Brgy. San Pedro, Puerto Princesa City, Palawan" />
                        <x-input label="Landmark (optional)" name="landmark" placeholder="e.g. Beside the blue gate, near the barangay hall" />

                        <div>
                            <input type="hidden" name="latitude" x-bind:value="lat ?? ''">
                            <input type="hidden" name="longitude" x-bind:value="lng ?? ''">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-button type="button" variant="secondary" size="sm" @click="locate()" ::disabled="locating">
                                    <x-icon name="crosshair" class="size-4" />
                                    <span x-text="locating ? 'Finding you…' : (lat ? 'Update my pinned location' : 'Pin my current location')">Pin my current location</span>
                                </x-button>
                                <button type="button" x-cloak x-show="lat" @click="clearPin()" class="rounded px-1 text-sm font-medium text-muted hover:text-red-600 hover:underline">Remove pin</button>
                            </div>
                            <p x-cloak x-show="geo" x-text="geo" role="status" :class="geoError ? 'text-red-600' : 'text-green-700'" class="mt-2 text-sm"></p>
                            <p class="mt-1.5 text-xs text-muted">Optional. Sharing your GPS pin helps the technician find you faster. It only works on https or localhost, and you can always type the address instead.</p>
                            <x-form-error :messages="array_merge($errors->get('latitude'), $errors->get('longitude'))" />
                        </div>
                    </div>
                </div>

                <div x-cloak x-show="method === 'walk_in'" class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/60 p-4 sm:p-5">
                    <div class="flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-white text-brand"><x-icon name="map-pin" class="size-5" /></span>
                        <div class="min-w-0 text-sm">
                            <h4 class="font-semibold text-navy">Bring your appliance to our shop</h4>
                            <p class="mt-1 font-medium text-slate-800">{{ config('shop.name') }}</p>
                            <p class="text-slate-700">{{ config('shop.address') }}</p>
                            <p class="mt-1 text-xs text-muted">Open {{ config('shop.hours') }} &middot; {{ config('shop.phone') }}</p>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(config('shop.name').', '.config('shop.address')) }}" target="_blank" rel="noopener noreferrer"
                               class="mt-2 inline-flex items-center gap-1 rounded font-semibold text-brand hover:underline"><x-icon name="external-link" class="size-4" /> Open shop location in Maps</a>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card>
                <h3 class="font-semibold text-navy">Preferred schedule</h3>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <x-input label="Date" name="preferred_date" type="date" required :min="now()->toDateString()" />
                    <x-input as="select" label="Time slot" name="preferred_time" required>
                        <option value="">Select a time slot</option>
                        @foreach ($slots as $s)
                            <option value="{{ $s }}" @selected(old('preferred_time') === $s)>{{ $s }}</option>
                        @endforeach
                    </x-input>
                </div>
            </x-card>

            <x-card>
                <h3 class="font-semibold text-navy">Problem details</h3>
                <div class="mt-4">
                    <x-input as="textarea" label="Describe the problem" name="description" required
                             hint="Include symptoms, noises, error codes, and when it started." placeholder="e.g. The fridge is not cooling and makes a clicking noise every few minutes." />
                </div>
            </x-card>

            <x-card>
                <h3 class="font-semibold text-navy">Attachments <span class="text-sm font-normal text-muted">(optional)</span></h3>
                <div x-data="uploader()" class="mt-4">
                    <div @dragover.prevent="drag = true" @dragleave.prevent="drag = false" @drop.prevent="drag = false; add($event.dataTransfer.files)"
                         :class="drag ? 'border-brand bg-blue-50' : 'border-slate-300 bg-slate-50'"
                         class="relative rounded-2xl border-2 border-dashed p-6 text-center transition-colors focus-within:border-brand">
                        <x-icon name="upload" class="mx-auto size-8 text-brand" />
                        <p class="mt-2 text-sm text-slate-700">Drag and drop files here, or
                            <label for="attachments" class="cursor-pointer font-semibold text-brand underline">browse your device</label>
                        </p>
                        <p class="mt-1 text-xs text-muted">JPG, PNG or PDF, up to 5 MB each, maximum 5 files.</p>
                        <input id="attachments" x-ref="input" type="file" name="attachments[]" multiple class="sr-only"
                               accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" @change="add($event.target.files)">
                    </div>

                    <ul x-cloak x-show="errors.length" class="mt-3 space-y-1 text-sm text-red-600" role="alert">
                        <template x-for="e in errors" :key="e"><li class="flex items-start gap-1.5"><x-icon name="alert-circle" class="mt-0.5 size-4 shrink-0" /><span x-text="e"></span></li></template>
                    </ul>
                    <x-form-error :messages="$attachmentErrors" />

                    <ul x-cloak x-show="files.length" class="mt-4 space-y-2" aria-label="Selected files">
                        <template x-for="(f, i) in files" :key="f.name + f.size">
                            <li class="flex items-center gap-3 rounded-xl border border-line p-2.5">
                                <template x-if="f.preview"><img :src="f.preview" alt="" class="size-10 shrink-0 rounded-lg object-cover"></template>
                                <template x-if="!f.preview"><span class="grid size-10 shrink-0 place-items-center rounded-lg bg-red-50 text-red-600"><x-icon name="file" class="size-5" /></span></template>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-navy" x-text="f.name"></p>
                                    <p class="text-xs text-muted" x-text="size(f.size)"></p>
                                </div>
                                <button type="button" @click="remove(i)" class="rounded-lg p-2 text-muted hover:bg-slate-100 hover:text-red-600" :aria-label="'Remove ' + f.name">
                                    <x-icon name="x" class="size-4" />
                                </button>
                            </li>
                        </template>
                    </ul>
                </div>
            </x-card>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-button variant="secondary" :href="route('requests.index')">Cancel</x-button>
                <x-button type="submit" ::disabled="submitting">
                    <span x-text="submitting ? 'Submitting request…' : 'Submit request'">Submit request</span>
                </x-button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('serviceRequestForm', (initial) => ({
                submitting: false,
                method: initial.method,
                lat: initial.lat,
                lng: initial.lng,
                address: initial.address || '',
                geo: initial.lat ? 'Location pinned. The technician will get a map link.' : '',
                geoError: false,
                locating: false,

                locate() {
                    if (!navigator.geolocation) {
                        this.geo = 'This browser cannot share your location. Please type the address instead.';
                        this.geoError = true;
                        return;
                    }
                    this.locating = true;
                    this.geo = '';
                    this.geoError = false;
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            this.lat = pos.coords.latitude.toFixed(7);
                            this.lng = pos.coords.longitude.toFixed(7);
                            this.geo = 'Location pinned. Looking up the address…';
                            this.fillAddress();
                        },
                        () => {
                            this.geo = 'We could not get your location. Allow location access, or type the address instead.';
                            this.geoError = true;
                            this.locating = false;
                        },
                        { enableHighAccuracy: true, timeout: 12000 }
                    );
                },

                // Turns the GPS pin into a readable address (OpenStreetMap). You can still edit it.
                async fillAddress() {
                    try {
                        const url = 'https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=18&accept-language=en&lat='
                            + encodeURIComponent(this.lat) + '&lon=' + encodeURIComponent(this.lng);
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        if (!data.display_name) throw new Error('no address');
                        this.address = data.display_name;
                        this.geo = 'Location pinned and address filled in. Please check it and add your house number if missing.';
                        this.geoError = false;
                    } catch (e) {
                        this.geo = 'Location pinned, but we could not look up the address. Please type it in.';
                        this.geoError = true;
                    } finally {
                        this.locating = false;
                    }
                },

                clearPin() {
                    this.lat = null;
                    this.lng = null;
                    this.geo = '';
                },
            }));
        });
    </script>
</x-layouts.app>
