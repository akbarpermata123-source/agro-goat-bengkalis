<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Sistem Informasi Agro Goat Bengkalis'); ?>

<?php $__env->startSection('content'); ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Jenis Kambing</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($totalProduk); ?></h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600 text-xl">
                <i class="fa-solid fa-box"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Stok Kambing</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($totalStok ?? 0); ?> Ekor</h3>
            </div>
            <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-amber-600 text-xl">
                <i class="fa-solid fa-warehouse"></i>
            </div>
        </div>

    </div>

    <div class="bg-gradient-to-r from-emerald-800 to-emerald-700 text-white p-6 rounded-xl shadow-sm flex flex-col justify-between">
        <div>
            <h2 class="text-2xl font-bold mb-2">Selamat Datang Kembali, <?php echo e(Auth::user()->name); ?>!</h2>
            <p class="text-emerald-100 text-sm leading-relaxed max-w-md">
                Melalui panel kendali Agro Goat Bengkalis ini, Anda dapat mengelola data ternak kambing dan stok dengan mudah.
            </p>
        </div>
        <div class="mt-4 flex gap-3">
            <a href="<?php echo e(route('admin.products.index')); ?>" class="bg-amber-400 hover:bg-amber-500 text-emerald-950 px-4 py-2 rounded-lg text-sm font-semibold shadow transition w-fit">
                Kelola Produk <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\THINKPAD\agro-goat-bengkalis\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>