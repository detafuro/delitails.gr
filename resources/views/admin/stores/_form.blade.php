@csrf
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 brush-card p-5 space-y-5" x-data="{ type: '{{ old('type', $store->type ?? \App\Models\Store::TYPE_SHOP) }}' }">
        <x-admin.form-input name="name" label="Store name" :value="$store->name" required/>
        <x-admin.form-input name="slug" label="Slug" :value="$store->slug" hint="Leave blank to auto-generate."/>
        <div>
            <x-admin.select name="type" label="Type" :value="$store->type ?? \App\Models\Store::TYPE_SHOP"
                :options="\App\Models\Store::TYPES" x-model="type"/>
            <p class="mt-1 text-xs text-ink/60">An e-shop shows just its name and a link to the website — no address, phone or map.</p>
        </div>
        <x-admin.form-input name="website" label="Website (URL)" :value="$store->website" type="url"
            hint="Shown as the Visit website button."/>
        <div x-show="type !== '{{ \App\Models\Store::TYPE_ESHOP }}'" class="space-y-5">
        <div class="grid sm:grid-cols-2 gap-4">
            <x-admin.form-input name="city" label="City" :value="$store->city"/>
            <x-admin.form-input name="postcode" label="Postcode" :value="$store->postcode"/>
        </div>
        <x-admin.form-input name="address" label="Address" :value="$store->address"/>
        <div class="grid sm:grid-cols-2 gap-4">
            <x-admin.form-input name="phone" label="Phone" :value="$store->phone"/>
            <x-admin.form-input name="email" label="Email" type="email" :value="$store->email"/>
        </div>
        <x-admin.textarea name="opening_hours" label="Opening hours" :value="$store->opening_hours" rows="5"
            hint="One line per day, eg. 'Mon–Fri: 09:00 – 18:00'."/>
        <x-admin.form-input name="map_link" label="Map link (URL)" :value="$store->map_link" type="url"/>
        <div class="grid sm:grid-cols-2 gap-4">
            <x-admin.form-input name="latitude" label="Latitude" :value="$store->latitude" type="number" step="any"/>
            <x-admin.form-input name="longitude" label="Longitude" :value="$store->longitude" type="number" step="any"/>
        </div>
        </div>
    </div>
    <div class="space-y-5">
        <div class="brush-card p-5 space-y-4">
            <h3 class="font-display text-lg font-extrabold uppercase">Visibility</h3>
            <x-admin.toggle name="is_active" label="Active" :value="$store->is_active ?? true"/>
            <x-admin.form-input name="sort_order" label="Sort order" :value="$store->sort_order ?? 0" type="number"/>
        </div>
    </div>
</div>
<div class="mt-6 flex gap-3">
    <button type="submit" class="btn-rough is-fire">{{ $store->exists ? 'Update store' : 'Create store' }}</button>
    <a href="{{ route('admin.stores.index') }}" class="btn-rough is-bone">Cancel</a>
</div>
