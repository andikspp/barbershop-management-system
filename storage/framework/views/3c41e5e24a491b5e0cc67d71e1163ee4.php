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
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Layanan</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola layanan barbershop dengan cepat dan rapi.</p>
            </div>
            <a
                href="<?php echo e(route('services.create')); ?>"
                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
            >
                + Tambah Layanan
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <?php if(session('success')): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Layanan</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1"><?php echo e($summary['total']); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Layanan Aktif</p>
                    <p class="text-2xl font-semibold text-green-600 mt-1"><?php echo e($summary['active']); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Harga Rata-rata</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">
                        Rp <?php echo e(number_format($summary['average_price'], 0, ',', '.')); ?>

                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Layanan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            <?php echo e($service->service_code ?: '-'); ?>

                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($service->service_name); ?></td>
                                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($service->duration_minutes); ?> menit</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            Rp <?php echo e(number_format((float) $service->price, 0, ',', '.')); ?>

                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($service->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'); ?>">
                                                <?php echo e($service->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-3">
                                                <form method="POST" action="<?php echo e(route('services.toggle-active', $service)); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <button
                                                        type="submit"
                                                        class="text-blue-600 hover:text-blue-800"
                                                    >
                                                        <?php echo e($service->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                                                    </button>
                                                </form>

                                                <a href="<?php echo e(route('services.edit', $service)); ?>" class="text-yellow-600 hover:text-yellow-700">Edit</a>

                                                <form method="POST" action="<?php echo e(route('services.destroy', $service)); ?>" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="text-red-600 hover:text-red-700">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">
                                            Belum ada data layanan.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if($services->hasPages()): ?>
                        <div class="mt-5">
                            <?php echo e($services->links()); ?>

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
<?php /**PATH D:\laragon\www\barbershop-system\resources\views/services/index.blade.php ENDPATH**/ ?>