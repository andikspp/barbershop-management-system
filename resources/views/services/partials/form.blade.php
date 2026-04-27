@php
    $isEdit = isset($service);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="service_code" value="Kode Layanan (Opsional)" />
        <x-text-input
            id="service_code"
            name="service_code"
            type="text"
            class="mt-1 block w-full"
            :value="old('service_code', $service->service_code ?? '')"
            placeholder="Contoh: SRV-001"
        />
        <x-input-error :messages="$errors->get('service_code')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="service_name" value="Nama Layanan" />
        <x-text-input
            id="service_name"
            name="service_name"
            type="text"
            class="mt-1 block w-full"
            :value="old('service_name', $service->service_name ?? '')"
            required
            maxlength="100"
        />
        <x-input-error :messages="$errors->get('service_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="price" value="Harga (Rupiah)" />
        <x-text-input
            id="price"
            name="price"
            type="number"
            class="mt-1 block w-full"
            :value="old('price', $service->price ?? '')"
            min="0"
            step="0.01"
            required
        />
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="duration_minutes" value="Durasi (Menit)" />
        <x-text-input
            id="duration_minutes"
            name="duration_minutes"
            type="number"
            class="mt-1 block w-full"
            :value="old('duration_minutes', $service->duration_minutes ?? '')"
            min="1"
            required
        />
        <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
    </div>
</div>

<div class="mt-6">
    <x-input-label for="description" value="Deskripsi (Opsional)" />
    <textarea
        id="description"
        name="description"
        rows="4"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        placeholder="Deskripsi singkat layanan..."
    >{{ old('description', $service->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-6">
    <input type="hidden" name="is_active" value="0">
    <label class="inline-flex items-center gap-2">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            @checked(old('is_active', $service->is_active ?? true))
        >
        <span class="text-sm text-gray-700">Layanan aktif</span>
    </label>
    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
</div>

<div class="mt-8 flex items-center gap-3">
    <x-primary-button>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Layanan' }}</x-primary-button>
    <a href="{{ route('services.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
</div>

