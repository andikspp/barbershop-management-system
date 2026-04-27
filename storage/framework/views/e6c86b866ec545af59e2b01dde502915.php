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
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Staff</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola data kapster yang akan dipakai pada alur booking.</p>
            </div>
            <a
                href="<?php echo e(route('kapster.create')); ?>"
                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition"
            >
                + Tambah Staff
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

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Staff</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1"><?php echo e($summary['total']); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Staff Aktif</p>
                    <p class="text-2xl font-semibold text-green-600 mt-1"><?php echo e($summary['active']); ?></p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Staff Nonaktif</p>
                    <p class="text-2xl font-semibold text-gray-700 mt-1"><?php echo e($summary['inactive']); ?></p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-5">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Ringkasan Jadwal Kapster</h3>
                        <p class="text-sm text-gray-500 mt-1">Pantau distribusi jadwal kerja seluruh kapster selama 1 minggu.</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-3">
                        <?php $__currentLoopData = $scheduleOverview['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500"><?php echo e($day['name']); ?></p>
                                <p class="text-sm text-green-700 mt-2">Kerja: <span class="font-semibold"><?php echo e($day['working']); ?></span></p>
                                <p class="text-sm text-gray-600">Libur: <span class="font-semibold"><?php echo e($day['off']); ?></span></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kapster</th>
                                    <?php $__currentLoopData = $scheduleOverview['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e($day['name']); ?></th>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__empty_1 = true; $__currentLoopData = $scheduleOverview['staffs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staffSchedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap">
                                            <?php echo e($staffSchedule['name']); ?>

                                            <?php if(! $staffSchedule['is_active']): ?>
                                                <span class="ml-2 inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-600">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <?php $__currentLoopData = $staffSchedule['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $daySchedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <td class="px-3 py-3 text-center text-xs whitespace-nowrap">
                                                <?php if($daySchedule['is_working']): ?>
                                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-green-100 text-green-800 font-medium">
                                                        <?php echo e($daySchedule['time_range'] ?? 'Kerja'); ?>

                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium">
                                                        Libur
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">
                                            Belum ada data jadwal kapster.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__empty_1 = true; $__currentLoopData = $staffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900"><?php echo e($staff->name); ?></td>
                                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($staff->phone ?: '-'); ?></td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($staff->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'); ?>">
                                                <?php echo e($staff->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-3">
                                                <form method="POST" action="<?php echo e(route('kapster.toggle-active', $staff)); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <button
                                                        type="submit"
                                                        class="text-blue-600 hover:text-blue-800"
                                                    >
                                                        <?php echo e($staff->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                                                    </button>
                                                </form>

                                                <a href="<?php echo e(route('kapster.edit', $staff)); ?>" class="text-yellow-600 hover:text-yellow-700">Edit</a>

                                                <form method="POST" action="<?php echo e(route('kapster.destroy', $staff)); ?>" onsubmit="return confirm('Yakin ingin menghapus staff ini?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="text-red-600 hover:text-red-700">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="px-4 py-10 text-center text-sm text-gray-500">
                                            Belum ada data staff.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if($staffs->hasPages()): ?>
                        <div class="mt-5">
                            <?php echo e($staffs->links()); ?>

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
<?php /**PATH D:\laragon\www\barbershop-system\resources\views/kapster/index.blade.php ENDPATH**/ ?>