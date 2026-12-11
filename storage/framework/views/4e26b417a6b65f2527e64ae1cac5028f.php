<?php $__env->startSection('title', 'Kelola Anggota - KasHIMTI'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Data Anggota Aktif HIMTI</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left"><tr><th class="p-2">NIM</th><th class="p-2">Nama</th><th class="p-2">Email</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-t">
                    <td class="p-2"><?php echo e($m->nim); ?></td>
                    <td class="p-2"><?php echo e($m->name); ?></td>
                    <td class="p-2"><?php echo e($m->email); ?></td>
                    <td class="p-2"><?php echo e($m->is_active ? 'Aktif' : 'Nonaktif'); ?></td>
                    <td class="p-2">
                        <form action="<?php echo e(route('members.toggle', $m)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="text-teal-700 font-semibold text-xs">Ubah Status</button></form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abah/Downloads/kas-himti/resources/views/members/index.blade.php ENDPATH**/ ?>