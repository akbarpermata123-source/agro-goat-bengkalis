<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Agro Goat Bengkalis</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f1f8e9;
            min-height: 100vh;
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

<body class="d-flex align-items-center py-4">
    <div class="container">
        <!-- Row dan Col ini yang membuat form tetap berada di tengah dan fleksibel -->
        <div class="row justify-content-center w-100 m-0">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card shadow border-0 p-4 rounded-4 bg-white">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-green">Daftar Akun</h3>
                        <small class="text-muted">Bergabung dengan Agro Goat Bengkalis</small>
                    </div>

                    <!-- Menampilkan Error Validasi Jika Ada -->
                    <?php if($errors->any()): ?>
                    <div class="alert alert-danger py-2 small rounded-3">
                        <ul class="mb-0 ps-3">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('register')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Nama Lengkap</label>
                            <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="form-control rounded-3" required placeholder="Nama Anda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat Email</label>
                            <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control rounded-3" required placeholder="nama@email.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Password</label>
                            <input type="password" name="password" class="form-control rounded-3" required placeholder="Minimal 6 karakter">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-3" required placeholder="Ulangi password">
                        </div>
                        <button type="submit" class="btn btn-green w-100 rounded-3 py-2 fw-semibold mb-3">Registrasi Akun</button>
                        <p class="text-center small text-muted">Sudah punya akun? <a href="<?php echo e(route('login')); ?>" class="text-green fw-semibold text-decoration-none">Masuk disini</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html><?php /**PATH C:\Users\THINKPAD\agro-goat-bengkalis\resources\views/auth/register.blade.php ENDPATH**/ ?>