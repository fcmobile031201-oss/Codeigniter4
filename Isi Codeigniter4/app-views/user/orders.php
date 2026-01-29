<style>
.order-card { border-radius:10px; transition:.2s; }
.order-card:hover { transform: translateY(-6px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
.badge-status-pending { background:#ffc107; color:#111; }
.badge-status-waiting { background:#0d6efd; color:#fff; }
.badge-status-paid { background:#198754; color:#fff; }
.badge-status-rejected { background:#dc3545; color:#fff; }
.thumb-proof { width:90px; height:60px; object-fit:cover; border-radius:6px; }
</style>

<div class="container">
    <h4 class="mb-4">Pesanan Saya</h4>

    <?php if (empty($orders)): ?>
        <div class="alert alert-light">Belum ada pesanan.</div>
    <?php endif; ?>

    <?php foreach($orders as $o): ?>
        <div class="card order-card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-bold">
                            ORDER #<?= $o['id'] ?> — <?= date('d M Y', strtotime($o['created_at'])) ?>
                        </div>
                        <small class="text-muted">
                            Total: Rp <?= number_format($o['total'],0,',','.') ?>
                        </small>
                    </div>

                    <div>
                        <?php if ($o['status'] == 'pending'): ?>
                            <span class="badge badge-status-pending">Pending (menunggu bukti)</span>

                        <?php elseif ($o['status'] == 'waiting_confirmation'): ?>
                            <span class="badge badge-status-waiting">Menunggu Verifikasi</span>

                        <?php elseif ($o['status'] == 'paid' || $o['status'] == 'dikonfirmasi'): ?>
                            <span class="badge badge-status-paid">Dikonfirmasi</span>

                        <?php elseif ($o['status'] == 'rejected'): ?>
                            <span class="badge badge-status-rejected">Ditolak</span>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <?php $count=0; foreach($o['items'] as $it): $count++; ?>
                    <?php if ($count <= 3): ?>
                        <div class="d-flex align-items-center mb-2">
                            <div class="me-2">️</div>
                            <div>
                                <div><?= esc($it['product_name']) ?> — 
                                    <small>Uk. <?= esc($it['size']) ?></small>
                                </div>
                                <small class="text-muted">Qty: <?= $it['qty'] ?></small>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if (count($o['items']) > 3): ?>
                    <div class="text-muted">
                        ... dan <?= count($o['items']) - 3 ?> produk lainnya
                    </div>
                <?php endif; ?>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div>Alamat: 
                            <small class="text-muted"><?= esc($o['address']) ?></small>
                        </div>
                        
                        <div>Nomor Telepon: 
                            <small class="text-muted fw-bold"><?= esc($o['phone_number']) ?></small>
                        </div>
                        
                        <div>Metode: 
                            <small class="text-muted fw-bold">
                                <?php 
                                    $pm = $o['payment_method'];
                                    
                                    if ($pm == 'BCA') {
                                        echo 'BCA (001001001 a.n Admin)';
                                    } elseif ($pm == 'BNI') {
                                        echo 'BNI (002002002 a.n Admin)';
                                    } elseif ($pm == 'Mandiri') {
                                        echo 'Mandiri (003003003 a.n Admin)';
                                    } elseif ($pm == 'Dana') {
                                        echo 'DANA (08123456789 a.n Admin)';
                                    } else {
                                        echo esc($pm); // Tampilkan apa adanya jika metode lain
                                    }
                                ?>
                            </small>
                        </div>

                    </div>

                    <div class="text-end">
                        <?php if ($o['payment_proof']): ?>
                            <a href="/<?= esc($o['payment_proof']) ?>" target="_blank">
                                <img src="/<?= esc($o['payment_proof']) ?>" class="thumb-proof">
                            </a>
                        <?php endif; ?>

                        <div class="mt-2">
                            <a href="/user/order/<?= $o['id'] ?>" 
                                class="btn btn-sm btn-outline-primary">Lihat Detail</a>

                            <?php if ($o['status'] == 'rejected'): ?>
                                <button class="btn btn-sm btn-warning"
                                        onclick="location.href='/user/order/<?= $o['id'] ?>'">
                                    Upload Bukti Baru
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>