<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jadwal Kapster</h2>
                <p class="text-sm text-gray-500 mt-1">Pantau distribusi jadwal kerja seluruh kapster selama 1 minggu.</p>
            </div>
            <a
                href="{{ route('kapster.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
            >
                &larr; Kembali ke Staff
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-3">
                @foreach ($scheduleOverview['days'] as $day)
                    <div class="bg-white border border-gray-200 rounded-lg p-3 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $day['name'] }}</p>
                        <p class="text-sm text-green-700 mt-2">Kerja: <span class="font-semibold">{{ $day['working'] }}</span></p>
                        <p class="text-sm text-gray-600">Libur: <span class="font-semibold">{{ $day['off'] }}</span></p>
                    </div>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6 border-b border-gray-100">
                    <form method="GET" action="{{ route('kapster.schedule') }}" class="flex flex-wrap items-end gap-3">
                        <div class="flex-1 min-w-[180px]">
                            <label for="search" class="block text-xs font-medium text-gray-500 mb-1">Cari Nama Kapster</label>
                            <input
                                type="text"
                                name="search"
                                id="search"
                                value="{{ $filters['search'] ?? '' }}"
                                placeholder="Ketik nama kapster..."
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

                        <div class="min-w-[150px]">
                            <label for="day" class="block text-xs font-medium text-gray-500 mb-1">Hari Kerja</label>
                            <select
                                name="day"
                                id="day"
                                class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-500 focus:ring-gray-500"
                            >
                                <option value="" @selected(($filters['day'] ?? '') === '')>Semua Hari</option>
                                @foreach ($scheduleOverview['days'] as $dayNumber => $day)
                                    <option value="{{ $dayNumber }}" @selected((string) ($filters['day'] ?? '') === (string) $dayNumber)>
                                        {{ $day['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
                            >
                                Terapkan
                            </button>

                            @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? 'all') !== 'all' || ($filters['day'] ?? '') !== '')
                                <a
                                    href="{{ route('kapster.schedule') }}"
                                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
                                >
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
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50">Kapster</th>
                                    @foreach ($scheduleOverview['days'] as $day)
                                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $day['name'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($scheduleOverview['staffs'] as $staffSchedule)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap sticky left-0 bg-white">
                                            {{ $staffSchedule['name'] }}
                                            @if (! $staffSchedule['is_active'])
                                                <span class="ml-2 inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-600">Nonaktif</span>
                                            @endif
                                        </td>
                                        @foreach ($staffSchedule['days'] as $daySchedule)
                                            <td class="px-3 py-3 text-center text-xs whitespace-nowrap">
                                                @if ($daySchedule['is_working'])
                                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-green-100 text-green-800 font-medium">
                                                        {{ $daySchedule['time_range'] ?? 'Kerja' }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium">
                                                        Libur
                                                    </span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">
                                            @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? 'all') !== 'all' || ($filters['day'] ?? '') !== '')
                                                Tidak ada kapster yang cocok dengan filter.
                                            @else
                                                Belum ada data jadwal kapster.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
