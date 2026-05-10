<?php
    $statusBadge = match ($booking->status) {
        'pending' => ['label' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-800'],
        'in_progress' => ['label' => 'Berlangsung', 'class' => 'bg-blue-100 text-blue-700'],
        'completed' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-700'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-700'],
        default => ['label' => ucfirst((string) $booking->status), 'class' => 'bg-gray-100 text-gray-700'],
    };

    $paymentStatus = (string) ($booking->payment_status ?? 'unpaid');
    $paymentStatusBadge = $paymentStatus === 'paid'
        ? ['label' => 'Lunas', 'class' => 'bg-green-100 text-green-700']
        : ['label' => 'Belum Dibayar', 'class' => 'bg-amber-100 text-amber-700'];

    $paymentMethodLabel = match ($booking->payment_method) {
        'cash' => 'Tunai',
        'qris' => 'QRIS',
        'debit' => 'Kartu Debit',
        default => '-',
    };

    $selectedPaymentStatus = old('payment_status', $paymentStatus);
    if (! in_array($selectedPaymentStatus, ['unpaid', 'paid'], true)) {
        $selectedPaymentStatus = 'unpaid';
    }

    $selectedPaymentMethod = old('payment_method', $booking->payment_method ?? 'cash');
    if (! in_array($selectedPaymentMethod, ['cash', 'qris', 'debit'], true)) {
        $selectedPaymentMethod = 'cash';
    }

    $cashReceivedValue = old('cash_received', $booking->cash_received ?? $booking->total_amount ?? 0);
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
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Booking</h2>
                <p class="text-sm text-gray-500 mt-1"><?php echo e($booking->booking_code); ?></p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('booking.index')); ?>" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                    Kembali ke Booking
                </a>
                <button
                    type="button"
                    id="print-receipt-button"
                    class="inline-flex items-center px-3 py-2 border border-indigo-300 rounded-md text-xs font-semibold text-indigo-700 uppercase tracking-widest hover:bg-indigo-50 transition"
                >
                    Print Struk
                </button>
                <a href="<?php echo e(route('booking.edit', $booking)); ?>" class="inline-flex items-center px-3 py-2 bg-gray-900 border border-transparent rounded-md text-xs font-semibold text-white uppercase tracking-widest hover:bg-black transition">
                    Ubah Booking
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <?php if($errors->any()): ?>
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="font-medium">Terjadi kesalahan pada input pembayaran:</p>
                    <ul class="mt-2 list-disc pl-5 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Tanggal</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e($booking->booking_date?->translatedFormat('d M Y') ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Jam Booking</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e(substr((string) $booking->booking_time, 0, 5)); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Status Layanan</p>
                        <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($statusBadge['class']); ?>"><?php echo e($statusBadge['label']); ?></span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Status Pembayaran</p>
                        <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($paymentStatusBadge['class']); ?>"><?php echo e($paymentStatusBadge['label']); ?></span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Pelanggan</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e($booking->customer?->name ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Kapster</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e($booking->staff?->name ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Total Durasi</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e((int) $booking->total_duration_minutes); ?> menit</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Waktu Bayar</p>
                        <p class="mt-1 text-sm font-medium text-gray-900"><?php echo e($booking->paid_at?->translatedFormat('d M Y H:i') ?? '-'); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900">Detail Layanan</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $booking->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900"><?php echo e($item->service_name_snapshot); ?></td>
                                    <td class="px-4 py-3 text-sm text-right text-gray-700"><?php echo e((int) $item->duration_minutes); ?> menit</td>
                                    <td class="px-4 py-3 text-sm text-right text-gray-700">Rp <?php echo e(number_format((float) $item->price, 0, ',', '.')); ?></td>
                                    <td class="px-4 py-3 text-sm text-right text-gray-700"><?php echo e((int) $item->qty); ?></td>
                                    <td class="px-4 py-3 text-sm text-right font-medium text-gray-900">Rp <?php echo e(number_format((float) $item->line_total, 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada detail layanan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-sm font-semibold text-gray-900">Ringkasan Pembayaran (Struk)</h3>
                        <button
                            type="button"
                            id="print-receipt-button-summary"
                            class="inline-flex items-center px-3 py-2 border border-indigo-300 rounded-md text-xs font-semibold text-indigo-700 uppercase tracking-widest hover:bg-indigo-50 transition"
                        >
                            Print Struk
                        </button>
                    </div>

                    <div id="receipt-print-area" class="mt-4 rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4 font-mono text-sm text-gray-800">
                        <div class="text-center">
                            <p class="font-semibold tracking-wide">CUKURKU BARBERSHOP</p>
                            <p class="text-xs">Struk Pembayaran</p>
                        </div>

                        <div class="my-3 border-t border-dashed border-gray-300"></div>

                        <div class="flex justify-between">
                            <span>Kode</span>
                            <span><?php echo e($booking->booking_code); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tanggal</span>
                            <span><?php echo e($booking->booking_date?->format('d/m/Y') ?? '-'); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Jam</span>
                            <span><?php echo e(substr((string) $booking->booking_time, 0, 5)); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pelanggan</span>
                            <span><?php echo e($booking->customer?->name ?? '-'); ?></span>
                        </div>

                        <div class="my-3 border-t border-dashed border-gray-300"></div>

                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>Rp <?php echo e(number_format((float) $booking->subtotal, 0, ',', '.')); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Diskon</span>
                            <span>Rp <?php echo e(number_format((float) $booking->discount_amount, 0, ',', '.')); ?></span>
                        </div>
                        <div class="mt-2 flex justify-between font-semibold">
                            <span>Total Bayar</span>
                            <span>Rp <?php echo e(number_format((float) $booking->total_amount, 0, ',', '.')); ?></span>
                        </div>

                        <div class="my-3 border-t border-dashed border-gray-300"></div>

                        <div class="flex justify-between">
                            <span>Status Bayar</span>
                            <span><?php echo e($paymentStatusBadge['label']); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Metode</span>
                            <span><?php echo e($paymentMethodLabel); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Uang Masuk</span>
                            <span>
                                <?php if($booking->payment_method === 'cash' && $booking->cash_received !== null): ?>
                                    Rp <?php echo e(number_format((float) $booking->cash_received, 0, ',', '.')); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span>Kembalian</span>
                            <span>Rp <?php echo e(number_format((float) $booking->change_amount, 0, ',', '.')); ?></span>
                        </div>

                        <div class="my-3 border-t border-dashed border-gray-300"></div>
                        <p class="text-center text-xs">Terima kasih atas kunjungan Anda</p>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-900">Input Pembayaran</h3>
                    <p class="mt-1 text-xs text-gray-500">Metode non-tunai yang tersedia: QRIS dan Kartu Debit.</p>

                    <form method="POST" action="<?php echo e(route('booking.payment.update', $booking)); ?>" class="mt-4 space-y-4">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>

                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'payment_status','value' => 'Status Pembayaran']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'payment_status','value' => 'Status Pembayaran']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <select
                                id="payment_status"
                                name="payment_status"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required
                            >
                                <option value="unpaid" <?php if($selectedPaymentStatus === 'unpaid'): echo 'selected'; endif; ?>>Belum Dibayar</option>
                                <option value="paid" <?php if($selectedPaymentStatus === 'paid'): echo 'selected'; endif; ?>>Lunas</option>
                            </select>
                        </div>

                        <div id="payment_method_wrapper">
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'payment_method','value' => 'Metode Pembayaran']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'payment_method','value' => 'Metode Pembayaran']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <select
                                id="payment_method"
                                name="payment_method"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="cash" <?php if($selectedPaymentMethod === 'cash'): echo 'selected'; endif; ?>>Tunai</option>
                                <option value="qris" <?php if($selectedPaymentMethod === 'qris'): echo 'selected'; endif; ?>>QRIS</option>
                                <option value="debit" <?php if($selectedPaymentMethod === 'debit'): echo 'selected'; endif; ?>>Kartu Debit</option>
                            </select>
                        </div>

                        <div id="cash_received_wrapper">
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'cash_received','value' => 'Uang Tunai Masuk (Rupiah)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'cash_received','value' => 'Uang Tunai Masuk (Rupiah)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'cash_received','name' => 'cash_received','type' => 'number','class' => 'mt-1 block w-full','value' => $cashReceivedValue,'min' => '0','step' => '0.01']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'cash_received','name' => 'cash_received','type' => 'number','class' => 'mt-1 block w-full','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cashReceivedValue),'min' => '0','step' => '0.01']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                        </div>

                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'change_preview','value' => 'Kembalian (Otomatis)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'change_preview','value' => 'Kembalian (Otomatis)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'change_preview','type' => 'text','class' => 'mt-1 block w-full bg-gray-50','value' => 'Rp 0','readonly' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'change_preview','type' => 'text','class' => 'mt-1 block w-full bg-gray-50','value' => 'Rp 0','readonly' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                            <p id="payment_helper_message" class="mt-2 text-xs text-gray-500"></p>
                        </div>

                        <div class="pt-2">
                            <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Simpan Pembayaran <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900">Catatan</h3>
                <p class="mt-2 text-sm text-gray-700"><?php echo e($booking->notes ?: '-'); ?></p>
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

<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const printReceiptButton = document.getElementById('print-receipt-button');
        const printReceiptButtonSummary = document.getElementById('print-receipt-button-summary');
        const receiptPrintArea = document.getElementById('receipt-print-area');
        const paymentStatusInput = document.getElementById('payment_status');
        const paymentMethodInput = document.getElementById('payment_method');
        const paymentMethodWrapper = document.getElementById('payment_method_wrapper');
        const cashReceivedWrapper = document.getElementById('cash_received_wrapper');
        const cashReceivedInput = document.getElementById('cash_received');
        const changePreviewInput = document.getElementById('change_preview');
        const helperMessage = document.getElementById('payment_helper_message');
        const totalAmount = Number(<?php echo json_encode((float) $booking->total_amount, 15, 512) ?>);

        const handlePrintReceipt = function () {
            if (!receiptPrintArea) {
                return;
            }

            if (!window.jspdf || !window.jspdf.jsPDF) {
                const printWindow = window.open('', '_blank', 'width=420,height=720');
                if (!printWindow) {
                    return;
                }

                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Print Struk</title>
                            <style>
                                body { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; margin: 16px; color: #111827; }
                            </style>
                        </head>
                        <body>${receiptPrintArea.outerHTML}</body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.focus();
                printWindow.print();
                printWindow.close();
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: [80, 220],
            });

            doc.setFont('courier', 'normal');
            doc.setFontSize(9);

            const lines = receiptPrintArea.innerText
                .split('\n')
                .map((line) => line.trim())
                .filter((line) => line.length > 0);

            const marginX = 6;
            const maxWidth = 68;
            const lineHeight = 4;
            let y = 8;

            lines.forEach((line) => {
                const wrapped = doc.splitTextToSize(line, maxWidth);
                wrapped.forEach((chunk) => {
                    doc.text(chunk, marginX, y);
                    y += lineHeight;
                });
            });

            const pdfBlobUrl = doc.output('bloburl');
            window.open(pdfBlobUrl, '_blank');
        };

        if (printReceiptButton && receiptPrintArea) {
            printReceiptButton.addEventListener('click', handlePrintReceipt);
        }

        if (printReceiptButtonSummary && receiptPrintArea) {
            printReceiptButtonSummary.addEventListener('click', handlePrintReceipt);
        }

        if (
            !paymentStatusInput ||
            !paymentMethodInput ||
            !paymentMethodWrapper ||
            !cashReceivedWrapper ||
            !cashReceivedInput ||
            !changePreviewInput ||
            !helperMessage
        ) {
            return;
        }

        const formatRupiah = function (value) {
            return new Intl.NumberFormat('id-ID').format(Math.max(0, Math.round(value)));
        };

        const recalculateChange = function () {
            const isPaid = paymentStatusInput.value === 'paid';
            const paymentMethod = paymentMethodInput.value;

            if (!isPaid) {
                changePreviewInput.value = 'Rp 0';
                helperMessage.textContent = 'Status belum dibayar. Data pembayaran tidak akan disimpan sebagai transaksi lunas.';
                return;
            }

            if (paymentMethod !== 'cash') {
                changePreviewInput.value = 'Rp 0';
                helperMessage.textContent = 'Pembayaran non-tunai (QRIS/Debit) tidak memiliki kembalian.';
                return;
            }

            const cashReceived = Number(cashReceivedInput.value || 0);
            const rawChange = cashReceived - totalAmount;
            const safeChange = Math.max(rawChange, 0);
            changePreviewInput.value = 'Rp ' + formatRupiah(safeChange);

            if (cashReceived < totalAmount) {
                helperMessage.textContent = 'Uang tunai masuk masih kurang dari total bayar.';
                return;
            }

            helperMessage.textContent = 'Kembalian dihitung otomatis dari total biaya layanan.';
        };

        const togglePaymentFields = function () {
            const isPaid = paymentStatusInput.value === 'paid';
            const isCashMethod = paymentMethodInput.value === 'cash';

            paymentMethodWrapper.classList.toggle('hidden', !isPaid);
            paymentMethodInput.disabled = !isPaid;
            paymentMethodInput.required = isPaid;

            cashReceivedWrapper.classList.toggle('hidden', !(isPaid && isCashMethod));
            cashReceivedInput.disabled = !(isPaid && isCashMethod);
            cashReceivedInput.required = isPaid && isCashMethod;

            recalculateChange();
        };

        paymentStatusInput.addEventListener('change', togglePaymentFields);
        paymentMethodInput.addEventListener('change', togglePaymentFields);
        cashReceivedInput.addEventListener('input', recalculateChange);

        togglePaymentFields();
    });
</script>


<?php /**PATH D:\laragon\www\barbershop-system\resources\views/booking/show.blade.php ENDPATH**/ ?>