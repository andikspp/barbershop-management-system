@php
    $isEdit = isset($customer);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="name" value="Nama Customer" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1 block w-full"
            :value="old('name', $customer->name ?? '')"
            required
            maxlength="100"
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" value="Telepon (Opsional)" />
        <x-text-input
            id="phone"
            name="phone"
            type="text"
            class="mt-1 block w-full"
            :value="old('phone', $customer->phone ?? '')"
            maxlength="30"
            placeholder="08xxxxxxxxxx"
        />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email (Opsional)" />
        <x-text-input
            id="email"
            name="email"
            type="email"
            class="mt-1 block w-full"
            :value="old('email', $customer->email ?? '')"
            maxlength="255"
            placeholder="nama@email.com"
        />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="birth_date" value="Tanggal Lahir (Opsional)" />
        <x-text-input
            id="birth_date"
            name="birth_date"
            type="date"
            class="mt-1 block w-full"
            :value="old('birth_date', isset($customer) && $customer->birth_date ? $customer->birth_date->format('Y-m-d') : '')"
        />
        <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
    </div>
</div>

<div class="mt-6">
    <x-input-label for="notes" value="Catatan (Opsional)" />
    <textarea
        id="notes"
        name="notes"
        rows="4"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        placeholder="Contoh: prefer kapster tertentu, riwayat alergi produk, dll."
    >{{ old('notes', $customer->notes ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
</div>

<div class="mt-6">
    <input type="hidden" name="is_active" value="0">
    <label class="inline-flex items-center gap-2">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            @checked(old('is_active', $customer->is_active ?? true))
        >
        <span class="text-sm text-gray-700">Customer aktif</span>
    </label>
    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
</div>

<div class="mt-8 flex items-center gap-3">
    <x-primary-button>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Customer' }}</x-primary-button>
    <a href="{{ route('customer.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
</div>
