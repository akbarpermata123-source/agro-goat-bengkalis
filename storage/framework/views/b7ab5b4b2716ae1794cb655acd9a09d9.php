<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - Agro Goat Bengkalis</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f1f8e9;
        }

        .btn-green {
            background-color: #2e7d32;
            color: white;
        }

        .btn-green:hover {
            background-color: #1b5e20;
            color: white;
        }

        .text-green {
            color: #2e7d32;
        }
    </style>
</head>

<body class="d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow border-0 p-4 rounded-4 bg-white">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-green">Agro Goat</h3>
                        <small class="text-muted">Sistem Penjualan Ternak Kambing Bengkalis</small>
                    </div>

                    <?php if(session('success')): ?>
                    <div class="alert alert-success py-2 small"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="alert alert-danger py-2 small"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <form action="<?php echo e(route('login')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat Email</label>
                            <input type="email" name="email" class="form-control rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Password</label>
                            <input type="password" name="password" class="form-control rounded-3" required>
                        </div>
                        <button type="submit" class="btn btn-green w-100 rounded-3 py-2 fw-semibold mb-3">Masuk ke Sistem</button>
                        <p class="text-center small text-muted">Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="text-green fw-semibold text-decoration-none">Daftar disini</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html><?php /**PATH C:\Users\THINKPAD\agro-goat-bengkalis\resources\views/auth/login.blade.php ENDPATH**/ ?>