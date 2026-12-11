<?php $__env->startSection('title', 'Pengaturan Kas Bulanan - KasHIMTI'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Pengaturan Nominal Kas & Generate Tagihan</h1>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold mb-3">Buat Tagihan Bulanan</h2>
        <form action="<?php echo e(route('settings.generate')); ?>" method="POST" class="space-y-3">
            <?php echo csrf_field(); ?>
            <div><label class="text-sm">Bulan (1-12)</label><input type="number" name="month" min="1" max="12" value="<?php echo e(now()->month); ?>" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="text-sm">Tahun</label><input type="number" name="year" value="<?php echo e(now()->year); ?>" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="text-sm">Nominal Kas (Rp)</label><input type="number" name="amount" value="25000" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="text-sm">Jatuh Tempo</label><input type="date" name="due_date" required class="w-full border rounded px-3 py-2"></div>
            <button type="submit" class="w-full bg-teal-700 text-white font-semibold py-2 rounded">Simpan & Buat Tagihan</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold mb-3">Riwayat Pengaturan Periode</h2>
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left"><tr><th class="p-2">Periode</th><th class="p-2">Nominal</th><th class="p-2">Jatuh Tempo</th><th class="p-2">Jumlah Tagihan</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t"><td class="p-2"><?php echo e($s->month); ?>/<?php echo e($s->year); ?></td><td class="p-2">Rp <?php echo e(number_format($s->amount, 0, ',', '.')); ?></td><td class="p-2"><?php echo e($s->due_date); ?></td><td class="p-2"><?php echo e($s->bills_count); ?> anggota</td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abah/Downloads/kas-himti/resources/views/settings/index.blade.php ENDPATH**/ ?>