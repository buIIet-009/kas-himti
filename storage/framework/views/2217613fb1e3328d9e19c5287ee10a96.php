<?php $__env->startSection('title', 'Daftar Tagihan Kas - KasHIMTI'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Daftar Tagihan Kas</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left"><tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Nominal</th><th class="p-2">Status</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-t"><td class="p-2"><?php echo e($bill->user->name); ?></td><td class="p-2"><?php echo e($bill->month); ?>/<?php echo e($bill->year); ?></td><td class="p-2">Rp <?php echo e(number_format($bill->amount, 0, ',', '.')); ?></td><td class="p-2"><?php echo e($bill->status); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abah/Downloads/kas-himti/resources/views/bills/index.blade.php ENDPATH**/ ?>