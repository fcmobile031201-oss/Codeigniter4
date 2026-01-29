<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Akun Pengguna</h4>
            <small class="text-muted">Kelola data pengguna terdaftar</small>
        </div>
        <a href="<?= base_url('admin/akun/add') ?>" class="btn btn-success shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> <span class="d-none d-sm-inline">Tambah Akun</span>
        </a>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($users)): ?>
        <div class="text-center py-5 bg-white rounded shadow-sm border">
            <i class="bi bi-people fs-1 text-muted"></i>
            <p class="mt-3 text-muted">Belum ada akun user terdaftar.</p>
        </div>
    <?php else: ?>

        <div class="table-responsive d-none d-md-block shadow-sm rounded">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-3">Nama Pengguna</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Role</th>
                        <th class="py-3">Kontak</th>
                        <th class="py-3">Terdaftar</th>
                        <th class="py-3 pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-dark"><?= esc($u['name']) ?></td>
                        <td class="text-muted"><?= esc($u['email']) ?></td>
                        <td>
                            <?php if($u['role'] == 'admin'): ?>
                                <span class="badge bg-primary">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">User</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($u['phone_number'] ?? '-') ?></td>
                        <td><small class="text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></small></td>
                        <td class="text-end pe-3">
                            <?php if ($u['role'] != 'admin'): ?>
                                <a href="<?= base_url('admin/akun/delete/' . $u['id']) ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus akun <?= esc($u['name']) ?>?');">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-block d-md-none">
            <?php foreach($users as $u): ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0 text-dark"><?= esc($u['name']) ?></h6>
                            <?php if($u['role'] == 'admin'): ?>
                                <span class="badge bg-primary">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">User</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2 text-muted small">
                            <i class="bi bi-envelope me-2 text-success"></i> <?= esc($u['email']) ?>
                        </div>
                        <div class="mb-2 text-muted small">
                            <i class="bi bi-telephone me-2 text-primary"></i> <?= esc($u['phone_number'] ?? '-') ?>
                        </div>
                        <div class="mb-3 text-muted small">
                            <i class="bi bi-calendar me-2 text-warning"></i> <?= date('d M Y', strtotime($u['created_at'])) ?>
                        </div>

                        <div class="border-top pt-2">
                            <?php if ($u['role'] != 'admin'): ?>
                                <a href="<?= base_url('admin/akun/delete/' . $u['id']) ?>" 
                                   class="btn btn-danger btn-sm w-100"
                                   onclick="return confirm('Hapus akun <?= esc($u['name']) ?>?');">
                                    <i class="bi bi-trash me-1"></i> Hapus Akun
                                </a>
                            <?php else: ?>
                                <button class="btn btn-light btn-sm w-100 text-muted border" disabled>
                                    <i class="bi bi-shield-lock me-1"></i> Akun Admin (Tidak bisa dihapus)
                                </button>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>