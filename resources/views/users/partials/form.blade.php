@php
    $isEdit = isset($user);
    $isSelf = $isEdit && auth()->user()->is($user);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="name" value="Nama" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
            :value="old('name', $user->name ?? '')" required maxlength="100" autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email (untuk login)" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
            :value="old('email', $user->email ?? '')" required maxlength="255" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="role" value="Role" />
        @if ($isSelf)
            <input type="hidden" name="role" value="{{ $user->role }}">
            <p class="mt-1 block w-full text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-md px-3 py-2">
                {{ $user->roleLabel() }} <span class="text-gray-400">(role akun sendiri tidak dapat diubah)</span>
            </p>
        @else
            <select id="role" name="role" required
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role ?? \App\Models\User::ROLE_KASIR) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        @endif
        <p class="mt-1 text-xs text-gray-500">
            Kasir: booking, antrian, customer. Owner: + kapster, layanan, laporan, hapus data. Superadmin: semua fitur + kelola user.
        </p>
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <div></div>

    <div>
        <x-input-label for="password" :value="$isEdit ? 'Password Baru (kosongkan jika tidak diganti)' : 'Password'" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
            autocomplete="new-password" :required="! $isEdit" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" value="Ulangi Password" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full"
            autocomplete="new-password" :required="! $isEdit" />
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <x-primary-button>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan User' }}</x-primary-button>
    <a href="{{ route('users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
</div>
