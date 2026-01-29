<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Konfirmasi Pembayaran</h4>
            <small class="text-muted">Kelola pesanan yang masuk dan verifikasi pembayaran</small>
        </div>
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

    <?php if (empty($orders)): ?>
        <div class="text-center py-5 bg-white rounded shadow-sm border">
            <i class="bi bi-inbox fs-1 text-muted"></i>
            <p class="mt-3 text-muted">Belum ada pesanan yang masuk saat ini.</p>
        </div>
    <?php else: ?>

        <div class="table-responsive d-none d-md-block shadow-sm rounded">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-3">Pelanggan</th>
                        <th class="py-3">Detail Barang</th>
                        <th class="py-3">Total Bayar</th>
                        <th class="py-3 text-center">Bukti Bayar</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 pe-3 text-end" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $o): ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-dark"><?= esc($o['user_name']) ?></div>
                            <small class="text-muted">Order #<?= $o['id'] ?></small>
                        </td>

                        <td>
                            <?php foreach ($o['items'] as $item): ?>
                                <div class="text-muted small mb-1">
                                    <i class="bi bi-box-seam me-1"></i> <?= esc($item['product_name']) ?> 
                                    <span class="fw-bold text-dark">x<?= $item['qty'] ?></span>
                                </div>
                            <?php endforeach; ?>
                        </td>

                        <td class="fw-bold text-success">
                            Rp <?= number_format($o['total'], 0, ',', '.') ?>
                        </td>

                        <td class="text-center">
                            <?php if(!empty($o['payment_proof'])): ?>
                                <a href="/<?= esc($o['payment_proof']) ?>" target="_blank" title="Lihat Bukti">
                                    <img src="/<?= esc($o['payment_proof']) ?>" 
                                         class="rounded border" 
                                         style="width:50px; height:50px; object-fit:cover;">
                                </a>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border">Belum Upload</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <?php if($o['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif($o['status'] == 'waiting_confirmation'): ?>
                                <span class="badge bg-info text-dark">Verifikasi</span>
                            <?php elseif($o['status'] == 'paid' || $o['status'] == 'dikonfirmasi'): ?>
                                <span class="badge bg-success">Lunas</span>
                            <?php elseif($o['status'] == 'rejected'): ?>
                                <span class="badge bg-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>

                        <td class="pe-3 text-end">
                            <?php if ($o['status'] == 'waiting_confirmation'): ?>
                                <div class="d-flex gap-1 justify-content-end">
                                    <form action="/admin/konfirmasi/confirm/<?= $o['id'] ?>" method="post">
                                        <button class="btn btn-sm btn-success" title="Terima">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <form action="/admin/konfirmasi/reject/<?= $o['id'] ?>" method="post">
                                        <button class="btn btn-sm btn-danger" title="Tolak">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php elseif (empty($o['payment_proof'])): ?>
                                <span class="text-muted small fst-italic">Menunggu Bukti</span>
                            <?php else: ?>
                                <span class="text-success small fw-bold"><i class="bi bi-check-all"></i> Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-block d-md-none">
            <?php foreach($orders as $o): ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        
                        <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-2">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?= esc($o['user_name']) ?></h6>
                                <small class="text-muted">#Order-<?= $o['id'] ?></small>
                            </div>
                            
                            <?php if($o['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif($o['status'] == 'waiting_confirmation'): ?>
                                <span class="badge bg-info text-dark">Verifikasi</span>
                            <?php elseif($o['status'] == 'paid' || $o['status'] == 'dikonfirmasi'): ?>
                                <span class="badge bg-success">Lunas</span>
                            <?php elseif($o['status'] == 'rejected'): ?>
                                <span class="badge bg-danger">Ditolak</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Barang Dipesan</small>
                            <?php foreach ($o['items'] as $item): ?>
                                <div class="text-dark small">
                                    • <?= esc($item['product_name']) ?> (x<?= $item['qty'] ?>)
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3 bg-light p-2 rounded">
                            <div class="d-flex align-items-center">
                                <?php if(!empty($o['payment_proof'])): ?>
                                    <a href="/<?= esc($o['payment_proof']) ?>" target="_blank">
                                        <img src="/<?= esc($o['payment_proof']) ?>" class="rounded border" style="width:40px; height:40px; object-fit:cover;">
                                    </a>
                                    <small class="ms-2 text-primary">Lihat Bukti</small>
                                <?php else: ?>
                                    <small class="text-muted fst-italic">Belum upload</small>
                                <?php endif; ?>
                            </div>
                            <div class="fw-bold text-success fs-5">
                                Rp <?= number_format($o['total'], 0, ',', '.') ?>
                            </div>
                        </div>

                        <?php if ($o['status'] == 'waiting_confirmation'): ?>
                            <div class="row g-2">
                                <div class="col-6">
                                    <form action="/admin/konfirmasi/confirm/<?= $o['id'] ?>" method="post">
                                        <button class="btn btn-success btn-sm w-100">
                                            <i class="bi bi-check-circle me-1"></i> Terima
                                        </button>
                                    </form>
                                </div>
                                <div class="col-6">
                                    <form action="/admin/konfirmasi/reject/<?= $o['id'] ?>" method="post">
                                        <button class="btn btn-danger btn-sm w-100">
                                            <i class="bi bi-x-circle me-1"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php elseif (empty($o['payment_proof'])): ?>
                            <button class="btn btn-light btn-sm w-100 text-muted" disabled>
                                Menunggu User Upload Bukti
                            </button>
                        <?php else: ?>
                            <button class="btn btn-light btn-sm w-100 text-success fw-bold border" disabled>
                                <i class="bi bi-check-all"></i> Transaksi Selesai
                            </button>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>