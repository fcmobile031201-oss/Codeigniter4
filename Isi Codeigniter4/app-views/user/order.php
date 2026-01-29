<style>
    /* Style Tambahan untuk Responsivitas */
    .order-card { 
        border-radius: 12px; 
        border: 1px solid #eee;
        transition: .2s; 
        background: #fff;
    }
    .order-card:hover { 
        transform: translateY(-4px); 
        box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
        border-color: #2bb673; /* Efek border hijau saat hover */
    }
    
    /* Badge Status */
    .badge-status-pending { background:#fff3cd; color:#856404; border:1px solid #ffeeba; }
    .badge-status-waiting { background:#cfe2ff; color:#084298; border:1px solid #b6d4fe; }
    .badge-status-paid { background:#d1e7dd; color:#0f5132; border:1px solid #badbcc; }
    .badge-status-rejected { background:#f8d7da; color:#842029; border:1px solid #f5c2c7; }

    /* Gambar Bukti Transfer */
    .thumb-proof { 
        width: 80px; 
        height: 80px; 
        object-fit: cover; 
        border-radius: 8px; 
        border: 2px solid #eee;
    }

    /* Agar list barang rapi */
    .item-row {
        padding: 8px 0;
        border-bottom: 1px dashed #eee;
    }
    .item-row:last-child { border-bottom: none; }
</style>

<div class="container-fluid"> <h4 class="mb-4 fw-bold">Pesanan Saya</h4>

    <?php if (empty($orders)): ?>
        <div class="alert alert-light text-center py-5 border">
            <h1 class="display-6">📄</h1>
            <p>Belum ada riwayat pesanan.</p>
            <a href="/" class="btn btn-sm btn-success">Mulai Belanja</a>
        </div>
    <?php endif; ?>

    <?php foreach($orders as $o): ?>
        <div class="card order-card mb-4">
            <div class="card-body p-4">
                
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 border-bottom pb-3">
                    
                    <div class="mb-2 mb-md-0">
                        <div class="fw-bold fs-5 text-dark">ORDER #<?= $o['id'] ?></div>
                        <div class="text-muted small">
                            <i class="bi bi-calendar"></i> <?= date('d M Y, H:i', strtotime($o['created_at'])) ?>
                        </div>
                    </div>

                    <div class="text-md-end">
                        <div class="fw-bold text-success fs-5">Rp <?= number_format($o['total'],0,',','.') ?></div>
                        
                        <div class="mt-1">
                            <?php if ($o['status'] == 'pending'): ?>
                                <span class="badge badge-status-pending rounded-pill px-3">Pending (Upload Bukti)</span>
                            <?php elseif ($o['status'] == 'waiting_confirmation'): ?>
                                <span class="badge badge-status-waiting rounded-pill px-3">Menunggu Verifikasi</span>
                            <?php elseif ($o['status'] == 'paid' || $o['status'] == 'dikonfirmasi'): ?>
                                <span class="badge badge-status-paid rounded-pill px-3"><i class="bi bi-check-circle"></i> Dikonfirmasi</span>
                            <?php elseif ($o['status'] == 'rejected'): ?>
                                <span class="badge badge-status-rejected rounded-pill px-3"><i class="bi bi-x-circle"></i> Ditolak</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    
                    <div class="col-12 col-md-7 mb-3 mb-md-0 border-end-md">
                        <h6 class="text-muted mb-3" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Produk Dibeli</h6>
                        
                        <?php $count=0; foreach($o['items'] as $it): $count++; ?>
                            <?php if ($count <= 3): ?>
                                <div class="item-row d-flex align-items-center">
                                    <div class="me-3 bg-light rounded p-2 text-success">
                                        🛍️ </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= esc($it['product_name']) ?></div>
                                        <div class="small text-muted">
                                            Size: <?= esc($it['size']) ?> &bull; Qty: <?= $it['qty'] ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if (count($o['items']) > 3): ?>
                            <div class="text-center mt-2">
                                <small class="text-muted fst-italic">+ <?= count($o['items']) - 3 ?> produk lainnya</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-md-5 ps-md-4">
                        <h6 class="text-muted mb-3" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Rincian Pengiriman</h6>
                        
                        <div class="mb-3">
                            <div class="small fw-bold text-dark">Alamat Penerima:</div>
                            <p class="small text-muted mb-2 lh-sm">
                                <?= esc($o['address']) ?> <br>
                                <span class="text-dark fw-bold">📞 <?= esc($o['phone_number']) ?></span>
                            </p>
                            
                            <div class="small fw-bold text-dark">Metode Pembayaran:</div>
                            <div class="small text-muted"><?= esc($o['payment_method']) ?></div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-4 pt-3 border-top">
                            <div>
                                <?php if ($o['payment_proof']): ?>
                                    <a href="/<?= esc($o['payment_proof']) ?>" target="_blank" title="Lihat Bukti">
                                        <img src="/<?= esc($o['payment_proof']) ?>" class="thumb-proof">
                                    </a>
                                <?php else: ?>
                                    <small class="text-muted fst-italic" style="font-size: 11px;">Belum ada bukti</small>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex flex-column align-items-end gap-2">
                                <a href="/user/order/<?= $o['id'] ?>" class="btn btn-sm btn-primary w-100">
                                    Lihat Detail
                                </a>
                                
                                <?php if ($o['status'] == 'rejected'): ?>
                                    <a href="/user/order/<?= $o['id'] ?>" class="btn btn-sm btn-warning w-100">
                                        Upload Ulang
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div> </div>
        </div>
    <?php endforeach; ?>
</div>