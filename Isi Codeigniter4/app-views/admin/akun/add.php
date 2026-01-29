<div class="container-fluid">
    
    <div class="d-flex align-items-center mb-4">
        <a href="<?= base_url('admin/akun') ?>" class="btn btn-outline-secondary btn-sm me-3 rounded-circle" style="width: 32px; height: 32px; padding: 0; line-height: 30px;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="fw-bold mb-0">Tambah Akun Baru</h4>
            <small class="text-muted">Isi formulir untuk mendaftarkan pengguna atau admin baru</small>
        </div>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            
            <form action="<?= base_url('admin/akun/save') ?>" method="post">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <h6 class="text-success fw-bold mb-3"><i class="bi bi-person-lines-fill me-2"></i>Data Pribadi</h6>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-bold text-muted">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" class="form-control" required placeholder="Contoh: John Doe">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-muted">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" required placeholder="email@contoh.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone_number" class="form-label small fw-bold text-muted">Nomor Telepon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                <input type="tel" name="phone_number" class="form-control" placeholder="0812xxxx (Opsional)">
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <h6 class="text-success fw-bold mb-3 mt-4 mt-md-0"><i class="bi bi-shield-lock-fill me-2"></i>Keamanan & Akses</h6>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-muted">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                                <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                            </div>
                            <div class="form-text small">Gunakan password yang kuat dan sulit ditebak.</div>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label small fw-bold text-muted">Role (Hak Akses)</label>
                            <div class="p-3 border rounded bg-light">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" checked>
                                    <label class="form-check-label" for="roleUser">
                                        <strong>User Biasa</strong> 
                                        <div class="text-muted small">Hanya bisa belanja dan melihat pesanan sendiri.</div>
                                    </label>
                                </div>
                                <hr class="my-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin">
                                    <label class="form-check-label" for="roleAdmin">
                                        <strong>Administrator</strong>
                                        <div class="text-muted small">Akses penuh ke dashboard admin (Hati-hati).</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2 justify-content-end">
                    <a href="<?= base_url('admin/akun') ?>" class="btn btn-light border text-muted px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4 fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Akun
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>