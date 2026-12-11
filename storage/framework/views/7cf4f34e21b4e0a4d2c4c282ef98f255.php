<?php $__env->startSection('title', 'Pemasukan Lain - KasHIMTI'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Pemasukan Lain (Non-Kas Anggota)</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left"><tr><th class="p-2">Tanggal</th><th class="p-2">Sumber</th><th class="p-2">Keterangan</th><th class="p-2">Nominal</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $incomes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-t"><td class="p-2"><?php echo e($inc->income_date->format('d/m/Y')); ?></td><td class="p-2"><?php echo e($inc->source_name); ?></td><td class="p-2"><?php echo e($inc->description); ?></td><td class="p-2">Rp <?php echo e(number_format($inc->amount, 0, ',', '.')); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abah/Downloads/kas-himti/resources/views/other_incomes/index.blade.php ENDPATH**/ ?>