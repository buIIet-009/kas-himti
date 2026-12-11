<?php $__env->startSection('title', 'Dashboard Bendahara - KasHIMTI'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold text-slate-800 mb-6">Dashboard Bendahara / Admin</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Saldo Kas Saat Ini</p>
        <p class="text-2xl font-bold text-teal-700 mt-1">Rp <?php echo e(number_format($saldoSaatIni, 0, ',', '.')); ?></p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Total Kas Anggota</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">Rp <?php echo e(number_format($totalKasMasuk, 0, ',', '.')); ?></p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Total Pengeluaran</p>
        <p class="text-2xl font-bold text-rose-700 mt-1">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Menunggu Verifikasi</p>
        <p class="text-2xl font-bold text-amber-600 mt-1"><?php echo e($pendingPayments->count()); ?> Pembayaran</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-lg mb-3">Pembayaran Menunggu Verifikasi</h2>
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Metode</th><th class="p-2">Aksi</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $pendingPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="p-2"><?php echo e($pay->bill->user->name); ?></td>
                        <td class="p-2"><?php echo e($pay->bill->month); ?>/<?php echo e($pay->bill->year); ?></td>
                        <td class="p-2"><?php echo e($pay->payment_method); ?></td>
                        <td class="p-2"><a href="<?php echo e(route('payments.verify.index')); ?>" class="text-teal-700 font-semibold">Periksa</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="p-4 text-center text-slate-400">Tidak ada antrean verifikasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-lg mb-3 text-rose-700">Deteksi Tunggakan Anggota</h2>
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Nominal</th><th class="p-2">Status</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $arrearsBills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="p-2"><?php echo e($bill->user->name); ?></td>
                        <td class="p-2"><?php echo e($bill->month); ?>/<?php echo e($bill->year); ?></td>
                        <td class="p-2">Rp <?php echo e(number_format($bill->amount, 0, ',', '.')); ?></td>
                        <td class="p-2"><span class="px-2 py-0.5 rounded text-xs bg-rose-100 text-rose-700"><?php echo e($bill->status); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="p-4 text-center text-slate-400">Semua anggota lunas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abah/Downloads/kas-himti/resources/views/dashboard/admin.blade.php ENDPATH**/ ?>