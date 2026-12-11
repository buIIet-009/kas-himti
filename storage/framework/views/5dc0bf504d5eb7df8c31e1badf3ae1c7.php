<?php $__env->startSection('title', 'Masuk - KasHIMTI'); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-xl shadow border border-slate-200">
    <h1 class="text-2xl font-bold text-teal-800 mb-1">Masuk ke KasHIMTI</h1>
    <p class="text-sm text-slate-500 mb-6">Sistem Informasi Manajemen Keuangan Kas HIMTI UNPAM</p>
    <form action="<?php echo e(route('login.post')); ?>" method="POST" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 rounded-lg">Masuk</button>
    </form>
    <p class="text-xs text-slate-500 mt-4 text-center">Belum terdaftar? <a href="<?php echo e(route('register')); ?>" class="text-teal-700 font-semibold">Daftar Anggota</a></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abah/Downloads/kas-himti/resources/views/auth/login.blade.php ENDPATH**/ ?>