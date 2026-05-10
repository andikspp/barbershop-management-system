<?php
    $wibNow = now()->setTimezone('Asia/Jakarta');
    $bookingDelta = (int) ($stats['booking_delta'] ?? 0);
    $bookingDeltaClass = $bookingDelta > 0 ? 'text-green-600' : ($bookingDelta < 0 ? 'text-red-600' : 'text-gray-500');
    $bookingDeltaText = $bookingDelta > 0
        ? '+'.$bookingDelta.' dari kemarin'
        : ($bookingDelta < 0 ? $bookingDelta.' dari kemarin' : 'Sama dengan kemarin');

    $todayRevenue = (float) ($stats['today_revenue'] ?? 0);
    $yesterdayRevenue = (float) ($stats['yesterday_revenue'] ?? 0);
    $revenueDeltaPct = $yesterdayRevenue > 0
        ? (($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100
        : ($todayRevenue > 0 ? 100 : 0);
    $revenueDeltaClass = $revenueDeltaPct > 0 ? 'text-green-600' : ($revenueDeltaPct < 0 ? 'text-red-600' : 'text-gray-500');
    $revenueDeltaText = ($revenueDeltaPct > 0 ? '+' : '').number_format($revenueDeltaPct, 1).'% dari kemarin';

    $statusLabels = [
        'pending' => ['label' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-700'],
        'in_progress' => ['label' => 'Berlangsung', 'class' => 'bg-blue-100 text-blue-700'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-700'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-700'],
    ];

    $serviceBarColors = ['bg-blue-500', 'bg-purple-500', 'bg-green-500', 'bg-yellow-500', 'bg-red-500'];
    $monthlyRevenueChange = (float) ($monthlySummary['revenue_change_pct'] ?? 0);
    $monthlyRevenueChangeClass = $monthlyRevenueChange >= 0 ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50';
?>

<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
                <p class="text-sm text-gray-500 mt-1">Selamat datang kembali, <?php echo e(Auth::user()->name); ?></p>
            </div>
            <div class="text-right">
                <p class="text-sm font-medium text-gray-700"><?php echo e($wibNow->locale('id')->translatedFormat('l, d F Y')); ?></p>
                <p class="text-xs text-gray-500"><?php echo e($wibNow->format('H:i')); ?> WIB</p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Booking Hari Ini</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format((int) ($stats['today_booking_count'] ?? 0), 0, ',', '.')); ?></p>
                            <p class="text-xs mt-1 <?php echo e($bookingDeltaClass); ?>"><?php echo e($bookingDeltaText); ?></p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-3">
                            <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Pendapatan Hari Ini</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rp <?php echo e(number_format($todayRevenue, 0, ',', '.')); ?></p>
                            <p class="text-xs mt-1 <?php echo e($revenueDeltaClass); ?>"><?php echo e($revenueDeltaText); ?></p>
                        </div>
                        <div class="bg-green-50 rounded-xl p-3">
                            <svg class="w-7 h-7 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Customer Baru</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format((int) ($stats['customer_new_month'] ?? 0), 0, ',', '.')); ?></p>
                            <p class="text-xs text-gray-400 mt-1">bulan ini</p>
                        </div>
                        <div class="bg-purple-50 rounded-xl p-3">
                            <svg class="w-7 h-7 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Kapster Aktif</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e((int) ($stats['active_staff'] ?? 0)); ?> / <?php echo e((int) ($stats['total_staff'] ?? 0)); ?></p>
                            <p class="text-xs text-yellow-600 mt-1"><?php echo e((int) ($stats['off_staff'] ?? 0)); ?> sedang libur</p>
                        </div>
                        <div class="bg-yellow-50 rounded-xl p-3">
                            <svg class="w-7 h-7 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 lg:col-span-1">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">Antrian Sekarang</h3>
                        <span class="text-xs bg-green-100 text-green-700 font-medium px-2 py-0.5 rounded-full">Live</span>
                    </div>

                    <div class="space-y-3">
                        <?php $__empty_1 = true; $__currentLoopData = $queueItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center gap-3 p-3 rounded-lg <?php echo e($item['status'] === 'in_progress' ? 'bg-blue-50 border border-blue-100' : 'bg-gray-50'); ?>">
                                <div class="flex-shrink-0 w-9 h-9 <?php echo e($item['status'] === 'in_progress' ? 'bg-blue-500' : 'bg-gray-300'); ?> text-white rounded-full flex items-center justify-center text-sm font-bold"><?php echo e($item['number']); ?></div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate"><?php echo e($item['customer_name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo e($item['service_text']); ?> - <?php echo e($item['staff_name']); ?></p>
                                </div>
                                <span class="text-xs <?php echo e($item['status'] === 'in_progress' ? 'text-blue-600' : 'text-gray-500'); ?> font-medium whitespace-nowrap">
                                    <?php echo e($item['status'] === 'in_progress' ? 'Sedang' : $item['time']); ?>

                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-gray-500">Belum ada antrian aktif hari ini.</p>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo e(route('antrian.index')); ?>" class="mt-4 block text-center text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat semua antrian</a>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 lg:col-span-2">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">Booking Hari Ini</h3>
                        <a href="<?php echo e(route('booking.index')); ?>" class="text-xs text-blue-600 hover:text-blue-700 font-medium">Lihat semua</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-xs text-gray-400 uppercase">
                                    <th class="text-left pb-3 font-medium">Waktu</th>
                                    <th class="text-left pb-3 font-medium">Customer</th>
                                    <th class="text-left pb-3 font-medium">Layanan</th>
                                    <th class="text-left pb-3 font-medium">Kapster</th>
                                    <th class="text-left pb-3 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php $__empty_1 = true; $__currentLoopData = $todayBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $badge = $statusLabels[$booking['status']] ?? ['label' => ucfirst($booking['status']), 'class' => 'bg-gray-100 text-gray-600'];
                                    ?>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-2.5 text-gray-600 font-medium"><?php echo e($booking['time']); ?></td>
                                        <td class="py-2.5 text-gray-900"><?php echo e($booking['customer_name']); ?></td>
                                        <td class="py-2.5 text-gray-600"><?php echo e($booking['service_text']); ?></td>
                                        <td class="py-2.5 text-gray-600"><?php echo e($booking['staff_name']); ?></td>
                                        <td class="py-2.5"><span class="text-xs px-2 py-0.5 rounded-full font-medium <?php echo e($badge['class']); ?>"><?php echo e($badge['label']); ?></span></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-sm text-gray-500">Belum ada booking hari ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-800 mb-4">Layanan Terpopuler Bulan Ini</h3>
                    <div class="space-y-3">
                        <?php $__empty_1 = true; $__currentLoopData = $popularServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1">
                                    <span class="text-gray-700"><?php echo e($service['name']); ?></span>
                                    <span class="text-gray-500 font-medium"><?php echo e(number_format((int) $service['count'], 0, ',', '.')); ?>x</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2">
                                    <div class="<?php echo e($serviceBarColors[$index % count($serviceBarColors)]); ?> h-2 rounded-full transition-all" style="width: <?php echo e($service['pct']); ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-gray-500">Belum ada data layanan bulan ini.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-800 mb-4">Status Kapster</h3>
                    <div class="space-y-3">
                        <?php $__empty_1 = true; $__currentLoopData = $staffStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                                <div class="relative flex-shrink-0">
                                    <div class="w-10 h-10 bg-gradient-to-br from-gray-300 to-gray-400 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        <?php echo e(strtoupper(substr($staff['name'], 0, 1))); ?>

                                    </div>
                                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full border-2 border-white <?php echo e($staff['status'] === 'busy' ? 'bg-blue-500' : ($staff['status'] === 'available' ? 'bg-green-500' : 'bg-gray-400')); ?>"></span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900"><?php echo e($staff['name']); ?></p>
                                    <p class="text-xs text-gray-500">
                                        <?php echo e($staff['customer'] ? 'Melayani: '.$staff['customer'] : $staff['label']); ?>

                                    </p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="text-xs font-semibold text-gray-700"><?php echo e($staff['total']); ?></span>
                                    <p class="text-xs text-gray-400">hari ini</p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-gray-500">Belum ada data kapster.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 lg:col-span-1">
                    <h3 class="font-semibold text-gray-800 mb-1">Ringkasan Bulan Ini</h3>
                    <p class="text-xs text-gray-400 mb-4"><?php echo e(now()->translatedFormat('F Y')); ?></p>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-gray-50">
                            <div>
                                <p class="text-xs text-gray-500">Total Pendapatan</p>
                                <p class="text-xl font-bold text-gray-900">Rp <?php echo e(number_format((float) ($monthlySummary['revenue'] ?? 0), 0, ',', '.')); ?></p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full font-medium <?php echo e($monthlyRevenueChangeClass); ?>">
                                <?php echo e($monthlyRevenueChange >= 0 ? '+' : ''); ?><?php echo e(number_format($monthlyRevenueChange, 1)); ?>%
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-50">
                            <p class="text-sm text-gray-600">Total Booking</p>
                            <p class="text-sm font-semibold text-gray-900"><?php echo e(number_format((int) ($monthlySummary['booking_count'] ?? 0), 0, ',', '.')); ?></p>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-50">
                            <p class="text-sm text-gray-600">Rata-rata per Hari</p>
                            <p class="text-sm font-semibold text-gray-900">Rp <?php echo e(number_format((float) ($monthlySummary['avg_daily_revenue'] ?? 0), 0, ',', '.')); ?></p>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-50">
                            <p class="text-sm text-gray-600">Customer Baru</p>
                            <p class="text-sm font-semibold text-gray-900"><?php echo e(number_format((int) ($monthlySummary['customer_new'] ?? 0), 0, ',', '.')); ?></p>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <p class="text-sm text-gray-600">No-show / Batal</p>
                            <p class="text-sm font-semibold text-red-600"><?php echo e(number_format((int) ($monthlySummary['cancelled_count'] ?? 0), 0, ',', '.')); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 lg:col-span-2">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">Aktivitas Terbaru</h3>
                    </div>

                    <div class="space-y-3">
                        <?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-0.5">
                                    <?php if($activity['color'] === 'green'): ?>
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                    <?php elseif($activity['color'] === 'blue'): ?>
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </div>
                                    <?php elseif($activity['color'] === 'purple'): ?>
                                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        </div>
                                    <?php else: ?>
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900"><?php echo e($activity['title']); ?></p>
                                    <p class="text-xs text-gray-500 truncate"><?php echo e($activity['desc']); ?></p>
                                </div>
                                <span class="text-xs text-gray-400 flex-shrink-0 whitespace-nowrap"><?php echo e($activity['time']); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-gray-500">Belum ada aktivitas terbaru.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-800 mb-1">Menu Utama</h3>
                <p class="text-xs text-gray-400 mb-4">Akses cepat ke semua fitur sistem</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-xl border-2 border-gray-900 bg-gray-900">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        </div>
                        <span class="text-xs font-medium text-white text-center">Dashboard</span>
                    </a>

                    <a href="<?php echo e(route('booking.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition-all group">
                        <div class="w-10 h-10 bg-blue-100 group-hover:bg-blue-200 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Booking</span>
                    </a>

                    <a href="<?php echo e(route('antrian.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-100 hover:border-orange-200 hover:bg-orange-50 transition-all group">
                        <div class="w-10 h-10 bg-orange-100 group-hover:bg-orange-200 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Antrian</span>
                    </a>

                    <a href="<?php echo e(route('kapster.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-100 hover:border-green-200 hover:bg-green-50 transition-all group">
                        <div class="w-10 h-10 bg-green-100 group-hover:bg-green-200 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Kapster</span>
                    </a>

                    <a href="<?php echo e(route('services.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50 transition-all group">
                        <div class="w-10 h-10 bg-purple-100 group-hover:bg-purple-200 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Layanan</span>
                    </a>

                    <a href="<?php echo e(route('customer.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-100 hover:border-teal-200 hover:bg-teal-50 transition-all group">
                        <div class="w-10 h-10 bg-teal-100 group-hover:bg-teal-200 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Customer</span>
                    </a>

                    <a href="#" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-100 hover:border-yellow-200 hover:bg-yellow-50 transition-all group">
                        <div class="w-10 h-10 bg-yellow-100 group-hover:bg-yellow-200 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Laporan</span>
                    </a>

                    <a href="<?php echo e(route('profile.edit')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-100 hover:border-gray-300 hover:bg-gray-50 transition-all group">
                        <div class="w-10 h-10 bg-gray-100 group-hover:bg-gray-200 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Pengaturan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\barbershop-system\resources\views/dashboard.blade.php ENDPATH**/ ?>