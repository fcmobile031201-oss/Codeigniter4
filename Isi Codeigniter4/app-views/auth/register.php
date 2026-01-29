<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - HokazShoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        /* Agar form ada di tengah secara vertikal */
        .min-vh-100 {
            min-height: 100vh;
        }
        /* Style input agar lebih enak disentuh di HP */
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
            <p class="text-muted">Buat akun baru untuk mulai belanja</p>
        </div>

        <div class="card shadow-lg">
            <div class="card-body p-4 p-md-5">

                <?php 
                $validation = session()->getFlashdata('validation');
                
                if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger text-center shadow-sm">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                
                <?php if($validation && $validation->getErrors()): ?>
                    <div class="alert alert-warning shadow-sm">
                        <small>Mohon lengkapi data berikut:</small>
                        <ul class="mb-0 ps-3">
                            <?php foreach($validation->getErrors() as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="/register" method="post">
                    <?= csrf_field() ?> 
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control <?= ($validation && $validation->hasError('name')) ? 'is-invalid' : '' ?>" 
                               value="<?= old('name') ?>" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small">Alamat Email</label>
                        <input type="email" name="email" class="form-control <?= ($validation && $validation->hasError('email')) ? 'is-invalid' : '' ?>" 
                               value="<?= old('email') ?>" placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small">Nomor HP</label>
                        <input type="tel" name="phone_number" class="form-control <?= ($validation && $validation->hasError('phone_number')) ? 'is-invalid' : '' ?>" 
                               value="<?= old('phone_number') ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small">Password</label>
                        <input type="password" name="password" class="form-control <?= ($validation && $validation->hasError('password')) ? 'is-invalid' : '' ?>" 
                               placeholder="Minimal 5 karakter" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary shadow-sm">
                            Daftar Sekarang
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <p class="small text-muted mb-0">Sudah punya akun?</p>
                        <a href="/login" class="text-decoration-none fw-bold">Masuk disini</a>
                    </div>

                </form>

            </div>
        </div>

        <div class="text-center mt-4 text-muted small">
            &copy; <?= date('Y') ?> Hokaz