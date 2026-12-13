<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Booking</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola jadwal booking customer secara terpusat.</p>
            </div>
            <a
                href="{{ route('booking.create') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
            >
                + Buat Booking
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Booking Hari Ini</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $summary['today_total'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Menunggu</p>
                    <p class="text-2xl font-semibold text-yellow-600 mt-1">{{ $summary['pending'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Sedang Berjalan</p>
                    <p class="text-2xl font-semibold text-blue-600 mt-1">{{ $summary['in_progress'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Selesai</p>
                    <p class="text-2xl font-semibold text-green-600 mt-1">{{ $summary['completed'] }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('booking.index') }}" class="mb-4">
                        <div class="flex flex-col sm:flex-row gap-3 sm:items-end">
                            <div class="w-full sm:max-w-sm">
                                <x-input-label for="booking_code" value="Cari Kode Booking" />
                                <x-text-input
                                    id="booking_code"
                                    name="booking_code"
                                    type="text"
                                    class="mt-1 block w-full"
                                    :value="$filters['booking_code'] ?? ''"
                                    placeholder="Contoh: BK-20260503"
                                />
                            </div>
                            <div class="flex items-center gap-2">
                                <x-primary-button type="submit">Cari</x-primary-button>
                                <a href="{{ route('booking.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kapster</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($bookings as $booking)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $booking->booking_code }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $booking->booking_date?->translatedFormat('d M Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ substr((string) $booking->booking_time, 0, 5) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $booking->customer_name ?: ($booking->customer?->name ?? '-') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $booking->staff?->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            @if ($booking->status === 'pending')
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Menunggu</span>
                                            @elseif ($booking->status === 'in_progress')
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Berlangsung</span>
                                            @elseif ($booking->status === 'cancelled')
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Dibatalkan</span>
                                            @else
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Selesai</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-3">
                                                <a href="{{ route('booking.show', $booking) }}" class="text-blue-600 hover:text-blue-700">Detail</a>
                                                <a href="{{ route('booking.edit', $booking) }}" class="text-yellow-600 hover:text-yellow-700">Edit</a>
                                                @can('owner')
                                                <form method="POST" action="{{ route('booking.destroy', $booking) }}" class="js-delete-form" data-delete-message="Yakin ingin menghapus booking ini?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-700">Hapus</button>
                                                </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-10 text-center text-sm text-gray-500">
                                            Belum ada data booking.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($bookings->hasPages())
                        <div class="mt-5">
                            {{ $bookings->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


