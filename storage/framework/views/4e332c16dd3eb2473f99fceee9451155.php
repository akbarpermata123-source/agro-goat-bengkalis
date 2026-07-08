<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> | Agro Goat Bengkalis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-emerald-800 text-white flex flex-col justify-between hidden md:flex">
            <div>
                <div class="p-5 text-xl font-bold tracking-wider border-b border-emerald-700 flex items-center gap-2">
                    <span class="text-2xl leading-none">🐐</span>
                    <span>Agro Goat <span class="text-amber-400">Bengkalis</span></span>
                </div>

                <nav class="p-4 space-y-2">
                    <a href="<?php echo e(route('admin.dashboard')); ?>"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition
                        <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-emerald-900 text-amber-400' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white'); ?>">
                        <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
                    </a>
                    <a href="<?php echo e(route('admin.products.index')); ?>"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition
                        <?php echo e(request()->routeIs('admin.products.*') ? 'bg-emerald-900 text-amber-400' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white'); ?>">
                        <i class="fa-solid fa-box w-5"></i> Data Produk
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-emerald-700 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-amber-400 text-emerald-900 flex items-center justify-center font-bold">
                        <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                    </div>
                    <div class="text-xs">
                        <p class="font-semibold"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-emerald-300"><?php echo e(Auth::user()->email); ?></p>
                    </div>
                </div>
                <form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-emerald-300 hover:text-rose-400 transition" title="Logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-y-auto">

            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <button class="text-gray-600 md:hidden block">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-xl font-bold text-gray-800"><?php echo $__env->yieldContent('page-title', 'Sistem Informasi Agro Goat Bengkalis'); ?></h1>
                </div>
                <div class="text-sm text-gray-500 font-medium">
                    <i class="fa-regular fa-calendar-days mr-1"></i> <?php echo e(date('d M Y')); ?>

                </div>
            </header>

            <div class="p-6 space-y-6">
                <?php if(session('success')): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-3 rounded-xl shadow-sm">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

</body>

</html>
<?php /**PATH C:\Users\THINKPAD\agro-goat-bengkalis\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>