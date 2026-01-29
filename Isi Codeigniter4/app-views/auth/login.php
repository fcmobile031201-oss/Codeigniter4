<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - HokazShoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .min-vh-100 {
            min-height: 100vh;
        }
        .form-control {
            padding: 12px;
            border-radius: 10px;
        }
        .btn-primary {
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }
        .card {
            border: none;
            border-radius: 15px;
        }
        .auth-logo {
            font-weight: bold;
            color: #0d6efd;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    
    <div class="col-12 col-md-8 col-lg-5 col-xl-4">

        <div class="text-center mb-4">
            <h2 class="auth-logo">HOKAZSHOES</h2>
            <p class="text-muted">Selamat datang kembali!</p>
        </div>

        <div class="card shadow-lg">
            <div class="card-body p-4 p-md-5">

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger text-center shadow-sm">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success text-center shadow-sm">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <form action="/login" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label text-muted small">Alamat Email</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= old('email') ?>" placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label text-muted small mb-0">Password</label>
                        </div>
                        <input type="password" name="password" class="form-control mt-2" 
                               placeholder="Masukkan password Anda" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary shadow-sm">
                            Masuk
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <p class="small text-muted mb-0">Belum punya akun?</p>
                        <a href="/register" class="text-decoration-none fw-bold">Daftar Sekarang</a>
                    </div>

                </form>

            </div>
        </div>
        
        <div class="text-center mt-4 text-muted small">
            &copy; <?= date('Y') ?> HokazShoes Store
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>