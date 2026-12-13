@php
    $roleBadge = [
        'superadmin' => 'bg-purple-100 text-purple-800',
        'owner' => 'bg-blue-100 text-blue-800',
        'kasir' => 'bg-gray-100 text-gray-700',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola User</h2>
                <p class="text-sm text-gray-500 mt-1">Akun login dan hak aksesnya.</p>
            </div>
            <a href="{{ route('users.create') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition">
                + Tambah User
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                        <p class="text-sm text-gray-500">{{ $label }}</p>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ (int) ($summary[$value] ?? 0) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6 border-b border-gray-100">
                    <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-end gap-3">
                        <div class="flex-1 min-w-[180px]">
                            <label for="search" class="block text-xs font-medium text-gray-500 mb-1">Cari Nama / Email</label>
                            <input type="text" name="search" id="search" value="{{ $filters['search'] }}"
                                placeholder="Ketik nama atau email..."
                                class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div class="min-w-[150px]">
                            <label for="role" class="block text-xs font-medium text-gray-500 mb-1">Role</label>
                            <select name="role" id="role"
                                class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-500 focus:ring-gray-500">
                                <option value="all" @selected($filters['role'] === 'all')>Semua Role</option>
                                @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['role'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition">
                                Terapkan
                            </button>
                            @if ($filters['search'] !== '' || $filters['role'] !== 'all')
                                <a href="{{ route('users.index') }}"
                                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ $user->name }}
                                            @if (auth()->user()->is($user))
                                                <span class="ml-1 text-xs text-gray-400">(Anda)</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $user->email }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $roleBadge[$user->role] ?? 'bg-gray-100 text-gray-700' }}">
                                                {{ $user->roleLabel() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <a href="{{ route('users.edit', $user) }}" title="Edit"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-gray-200 text-yellow-600 hover:bg-yellow-50 hover:border-yellow-300 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </a>

                                                @unless (auth()->user()->is($user))
                                                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline-flex m-0 js-delete-form"
                                                        data-delete-message="Yakin ingin menghapus akun {{ $user->email }}?">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Hapus"
                                                            class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-gray-200 text-red-600 hover:bg-red-50 hover:border-red-300 transition">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endunless
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">Tidak ada user yang cocok.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
