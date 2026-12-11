<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'KasHIMTI - Manajemen Kas Organisasi'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-teal-800 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="<?php echo e(route('dashboard')); ?>" class="font-bold text-lg tracking-tight">KasHIMTI</a>
                <?php if(auth()->guard()->check()): ?>
                    <div class="hidden md:flex items-center gap-4 text-sm text-teal-100">
                        <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-white">Dashboard</a>
                        <a href="<?php echo e(route('bills.index')); ?>" class="hover:text-white">Tagihan Kas</a>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <a href="<?php echo e(route('settings.index')); ?>" class="hover:text-white">Atur Kas</a>
                            <a href="<?php echo e(route('payments.verify.index')); ?>" class="hover:text-white">Verifikasi</a>
                            <a href="<?php echo e(route('other-incomes.index')); ?>" class="hover:text-white">Pemasukan Lain</a>
                            <a href="<?php echo e(route('expenses.index')); ?>" class="hover:text-white">Pengeluaran</a>
                            <a href="<?php echo e(route('reports.monthly')); ?>" class="hover:text-white">Laporan Bulanan</a>
                            <a href="<?php echo e(route('members.index')); ?>" class="hover:text-white">Anggota</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if(auth()->guard()->check()): ?>
                <div class="flex items-center gap-3 text-sm">
                    <span class="bg-teal-700 px-2.5 py-1 rounded text-xs">
                        <?php echo e(auth()->user()->name); ?> (<?php echo e(auth()->user()->isAdmin() ? 'Bendahara' : 'Anggota'); ?>)
                    </span>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 px-3 py-1 rounded text-xs font-medium">Keluar</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">
        <?php if(session('success')): ?>
            <div class="mb-4 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded">
                <ul class="list-disc list-inside text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-white border-t border-slate-200 py-3 text-center text-xs text-slate-500">
        KasHIMTI &copy; <?php echo e(date('Y')); ?> Himpunan Mahasiswa Teknik Informatika — Universitas Pamulang
    </footer>
</body>
</html>
<?php /**PATH /home/abah/Downloads/kas-himti/resources/views/layouts/app.blade.php ENDPATH**/ ?>