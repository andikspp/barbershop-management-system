@php
    $statusBadges = [
        'pending' => ['label' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-700'],
        'in_progress' => ['label' => 'Berlangsung', 'class' => 'bg-blue-100 text-blue-700'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-700'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-700'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Customer</h2>
                <p class="text-sm text-gray-500 mt-1">Riwayat aktivitas customer di barbershop ini.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('customer.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                    Kembali
                </a>
                <a href="{{ route('customer.edit', $customer) }}" class="inline-flex items-center px-3 py-2 bg-gray-900 border border-transparent rounded-md text-xs font-semibold text-white uppercase tracking-widest hover:bg-black transition">
                    Ubah Customer
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Nama</p>
                        <p class="mt-1 text-sm font-medium text-gray-900">{{ $customer->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Telepon</p>
                        <p class="mt-1 text-sm font-medium text-gray-900">{{ $customer->phone ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Email</p>
                        <p class="mt-1 text-sm font-medium text-gray-900">{{ $customer->email ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Status</p>
                        @if ($customer->is_active)
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Aktif</span>
                        @else
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Kunjungan</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ number_format((int) $summary['total_visits'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Kunjungan Selesai</p>
                    <p class="text-2xl font-semibold text-green-600 mt-1">{{ number_format((int) $summary['completed_visits'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Booking Dibatalkan</p>
                    <p class="text-2xl font-semibold text-red-600 mt-1">{{ number_format((int) $summary['cancelled_visits'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Belanja</p>
                    <p class="text-2xl font-semibold text-blue-600 mt-1">Rp {{ number_format((float) $summary['total_spending'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Kunjungan Terakhir</p>
                    <p class="text-sm font-semibold text-gray-900 mt-1">
                        @if ($summary['last_visit'])
                            {{ $summary['last_visit']->booking_date?->translatedFormat('d M Y') }}
                        @else
                            -
                        @endif
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-base font-semibold text-gray-800">Riwayat Booking</h3>
                    <p class="text-sm text-gray-500 mt-1">Daftar booking customer ini pada barbershop aktif.</p>

                    <div class="overflow-x-auto mt-4">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Booking</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kapster</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($bookings as $booking)
                                    @php
                                        $servicesText = $booking->items
                                            ->pluck('service_name_snapshot')
                                            ->filter()
                                            ->unique()
                                            ->take(2)
                                            ->implode(' + ');
                                        $badge = $statusBadges[$booking->status] ?? ['label' => ucfirst((string) $booking->status), 'class' => 'bg-gray-100 text-gray-700'];
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $booking->booking_code }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $booking->booking_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ substr((string) $booking->booking_time, 0, 5) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $servicesText !== '' ? $servicesText : '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $booking->staff?->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right">
                                            <a href="{{ route('booking.show', $booking) }}" class="text-blue-600 hover:text-blue-700">Lihat Booking</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-10 text-center text-sm text-gray-500">
                                            Customer ini belum punya riwayat booking.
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
