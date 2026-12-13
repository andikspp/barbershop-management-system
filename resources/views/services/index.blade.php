<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Layanan</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola layanan barbershop dengan cepat dan rapi.</p>
            </div>
            <a href="{{ route('services.create') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition">
                + Tambah Layanan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Layanan</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $summary['total'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Layanan Aktif</p>
                    <p class="text-2xl font-semibold text-green-600 mt-1">{{ $summary['active'] }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6 border-b border-gray-100">
                    <form method="GET" action="{{ route('services.index') }}" class="flex flex-wrap items-end gap-3">
                        @if (($filters['sort'] ?? '') !== '')
                            <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                            <input type="hidden" name="direction" value="{{ $filters['direction'] ?? 'asc' }}">
                        @endif

                        <div class="flex-1 min-w-[180px]">
                            <label for="search" class="block text-xs font-medium text-gray-500 mb-1">Cari Nama / Kode Layanan</label>
                            <input
                                type="text"
                                name="search"
                                id="search"
                                value="{{ $filters['search'] ?? '' }}"
                                placeholder="Ketik nama atau kode layanan..."
                                class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-500 focus:ring-gray-500"
                            >
                        </div>

                        <div class="min-w-[150px]">
                            <label for="status" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                            <select
                                name="status"
                                id="status"
                                class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-500 focus:ring-gray-500"
                            >
                                <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>Semua Status</option>
                                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
                            >
                                Terapkan
                            </button>

                            @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? 'all') !== 'all' || ($filters['sort'] ?? '') !== '')
                                <a
                                    href="{{ route('services.index') }}"
                                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
                                >
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="p-6 text-gray-900">
                    @php
                        $sortLink = function (string $column) use ($filters) {
                            $direction = ($filters['sort'] ?? '') === $column && ($filters['direction'] ?? 'asc') === 'asc'
                                ? 'desc'
                                : 'asc';

                            $query = array_merge(request()->query(), ['sort' => $column, 'direction' => $direction]);
                            unset($query['page']);

                            return route('services.index', $query);
                        };
                    @endphp
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kode</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ $sortLink('service_name') }}" class="inline-flex items-center gap-1 hover:text-gray-700">
                                            Nama Layanan
                                            @if (($filters['sort'] ?? '') === 'service_name')
                                                <span>{{ ($filters['direction'] ?? 'asc') === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ $sortLink('duration_minutes') }}" class="inline-flex items-center gap-1 hover:text-gray-700">
                                            Durasi
                                            @if (($filters['sort'] ?? '') === 'duration_minutes')
                                                <span>{{ ($filters['direction'] ?? 'asc') === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ $sortLink('price') }}" class="inline-flex items-center gap-1 hover:text-gray-700">
                                            Harga
                                            @if (($filters['sort'] ?? '') === 'price')
                                                <span>{{ ($filters['direction'] ?? 'asc') === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($services as $service)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ $service->service_code ?: '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $service->service_name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $service->duration_minutes }}
                                            menit</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            Rp {{ number_format((float) $service->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <span
                                                class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <form
                                                    method="POST"
                                                    action="{{ route('services.toggle-active', $service) }}"
                                                    class="inline-flex m-0 js-confirm-form"
                                                    data-confirm-title="{{ $service->is_active ? 'Nonaktifkan Layanan' : 'Aktifkan Layanan' }}"
                                                    data-confirm-message="Yakin ingin {{ $service->is_active ? 'menonaktifkan' : 'mengaktifkan' }} {{ $service->service_name }}?"
                                                >
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        type="submit"
                                                        title="{{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-gray-200 text-blue-600 hover:bg-blue-50 hover:border-blue-300 transition"
                                                    >
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v9m6.364-6.364a9 9 0 11-12.728 0"/>
                                                        </svg>
                                                    </button>
                                                </form>

                                                <a
                                                    href="{{ route('services.edit', $service) }}"
                                                    title="Edit"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-gray-200 text-yellow-600 hover:bg-yellow-50 hover:border-yellow-300 transition"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </a>

                                                <form method="POST" action="{{ route('services.destroy', $service) }}" class="inline-flex m-0 js-delete-form" data-delete-message="Yakin ingin menghapus layanan ini?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        title="Hapus"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-gray-200 text-red-600 hover:bg-red-50 hover:border-red-300 transition"
                                                    >
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">
                                            @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? 'all') !== 'all')
                                                Tidak ada layanan yang cocok dengan filter.
                                            @else
                                                Belum ada data layanan.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($services->hasPages())
                        <div class="mt-5">
                            {{ $services->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
