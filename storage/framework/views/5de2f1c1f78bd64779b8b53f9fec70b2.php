<?php
    $statusBadges = [
        'pending' => ['label' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-700'],
        'in_progress' => ['label' => 'Berlangsung', 'class' => 'bg-blue-100 text-blue-700'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-700'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-700'],
    ];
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
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Customer</h2>
                <p class="text-sm text-gray-500 mt-1">Riwayat aktivitas customer di barbershop ini.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('customer.index')); ?>" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                    Kembali
                </a>
                <a href="<?php echo e(route('customer.edit', $customer)); ?>" class="inline-flex items-center px-3 py-2 bg-gray-900 border border-transparent rounded-md text-xs font-semibold text-white uppercase tracking-widest hover:bg-black transition">
                    Ubah Customer
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Nama</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e($customer->name); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Telepon</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e($customer->phone ?: '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Email</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e($customer->email ?: '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Status</p>
                        <?php if($customer->is_active): ?>
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Aktif</span>
                        <?php else: ?>
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Kunjungan</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1"><?php echo e(number_format((int) $summary['total_visits'], 0, ',', '.')); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Kunjungan Selesai</p>
                    <p class="text-2xl font-semibold text-green-600 mt-1"><?php echo e(number_format((int) $summary['completed_visits'], 0, ',', '.')); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Booking Dibatalkan</p>
                    <p class="text-2xl font-semibold text-red-600 mt-1"><?php echo e(number_format((int) $summary['cancelled_visits'], 0, ',', '.')); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Belanja</p>
                    <p class="text-2xl font-semibold text-blue-600 mt-1">Rp <?php echo e(number_format((float) $summary['total_spending'], 0, ',', '.')); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Kunjungan Terakhir</p>
                    <p class="text-sm font-semibold text-gray-900 mt-1">
                        <?php if($summary['last_visit']): ?>
                            <?php echo e($summary['last_visit']->booking_date?->translatedFormat('d M Y')); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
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
                                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $servicesText = $booking->items
                                            ->pluck('service_name_snapshot')
                                            ->filter()
                                            ->unique()
                                            ->take(2)
                                            ->implode(' + ');
                                        $badge = $statusBadges[$booking->status] ?? ['label' => ucfirst((string) $booking->status), 'class' => 'bg-gray-100 text-gray-700'];
                                    ?>
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900"><?php echo e($booking->booking_code); ?></td>
                                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($booking->booking_date?->translatedFormat('d M Y') ?? '-'); ?></td>
                                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e(substr((string) $booking->booking_time, 0, 5)); ?></td>
                                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($servicesText !== '' ? $servicesText : '-'); ?></td>
                                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($booking->staff?->name ?? '-'); ?></td>
                                        <td class="px-4 py-3 text-sm text-gray-700">Rp <?php echo e(number_format((float) $booking->total_amount, 0, ',', '.')); ?></td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($badge['class']); ?>"><?php echo e($badge['label']); ?></span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right">
                                            <a href="<?php echo e(route('booking.show', $booking)); ?>" class="text-blue-600 hover:text-blue-700">Lihat Booking</a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-10 text-center text-sm text-gray-500">
                                            Customer ini belum punya riwayat booking.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if($bookings->hasPages()): ?>
                        <div class="mt-5">
                            <?php echo e($bookings->links()); ?>

                        </div>
                    <?php endif; ?>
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
<?php /**PATH D:\laragon\www\barbershop-system\resources\views/customer/show.blade.php ENDPATH**/ ?>