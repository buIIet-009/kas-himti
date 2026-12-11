<?php $__env->startSection('title', 'Verifikasi Pembayaran - KasHIMTI'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold mb-4">Verifikasi Pembayaran Anggota</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left">
            <tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Metode</th><th class="p-2">Bukti</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-t">
                    <td class="p-2"><?php echo e($pay->bill->user->name); ?></td>
                    <td class="p-2"><?php echo e($pay->bill->month); ?>/<?php echo e($pay->bill->year); ?></td>
                    <td class="p-2"><?php echo e($pay->payment_method); ?></td>
                    <td class="p-2"><a href="<?php echo e(asset('storage/' . $pay->proof_path)); ?>" target="_blank" class="text-teal-700 underline">Lihat Bukti</a></td>
                    <td class="p-2"><?php echo e($pay->verification_status); ?></td>
                    <td class="p-2 flex gap-2">
                        <?php if($pay->verification_status === 'Menunggu verifikasi'): ?>
                            <form action="<?php echo e(route('payments.approve', $pay)); ?>" method="POST"><?php echo csrf_field(); ?><button class="bg-emerald-600 text-white px-2.5 py-1 rounded text-xs">Setujui (Lunas)</button></form>
                            <form action="<?php echo e(route('payments.reject', $pay)); ?>" method="POST"><?php echo csrf_field(); ?><button class="bg-rose-600 text-white px-2.5 py-1 rounded text-xs">Tolak</button></form>
                        <?php else: ?>
                            <span class="text-slate-400 text-xs">Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abah/Downloads/kas-himti/resources/views/payments/verify.blade.php ENDPATH**/ ?>