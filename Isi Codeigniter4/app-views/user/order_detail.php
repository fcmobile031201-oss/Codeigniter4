<div class="container-fluid mt-4 mb-5">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Order #<?= esc($order['id']) ?></h4>
            <div class="text-muted small">
                <i class="bi bi-clock"></i> Dibuat pada: <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
            </div>
        </div>
        <div class="mt-2 mt-md-0">
            <?php
                $s = $order['status'];
                if ($s == 'pending'): ?>
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2 border border-warning shadow-sm">
                        <i class="bi bi-hourglass-split"></i> Pending (Menunggu Bukti)
                    </span>
                <?php elseif ($s == 'waiting_confirmation'): ?>
                    <span class="badge bg-info text-dark fs-6 px-3 py-2 border border-info shadow-sm">
                        <i class="bi bi-search"></i> Menunggu Verifikasi Admin
                    </span>
                <?php elseif ($s == 'dikonfirmasi' || $s == 'paid'): ?>
                    <span class="badge bg-success fs-6 px-3 py-2 border border-success shadow-sm">
                        <i class="bi bi-check-circle-fill"></i> Pembayaran Dikonfirmasi
                    </span>
                <?php elseif ($s == 'rejected' || $s == 'ditolak'): ?>
                    <span class="badge bg-danger fs-6 px-3 py-2 border border-danger shadow-sm">
                        <i class="bi bi-x-circle-fill"></i> Ditolak
                    </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        
        <div class="col-12 col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-bag-check me-2 text-primary"></i>Daftar Produk Dibeli</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3">Produk</th>
                                    <th class="py-3">Harga</th>
                                    <th class="py-3 text-center">Qty</th>
                                    <th class="pe-4 py-3 text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($items as $it): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <?php if(!empty($it['image'])): ?>
                                                    <img src="/uploads/<?= esc($it['image']) ?>" 
                                                         style="width:60px; height:60px; object-fit:cover; border-radius:8px;" class="me-3 border">
                                                <?php else: ?>
                                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center me-3" 
                                                         style="width:60px; height:60px;">
                                                        <small class="text-muted" style="font-size:10px;">NO IMG</small>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-bold text-dark mb-1"><?= esc($it['product_name']) ?></div>
                                                    <span class="badge bg-light text-dark border">Size: <?= esc($it['size']) ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp <?= number_format($it['price'],0,',','.') ?></td>
                                        <td class="text-center"><?= $it['qty'] ?></td>
                                        <td class="pe-4 text-end fw-bold text-dark">
                                            Rp <?= number_format($it['price'] * $it['qty'],0,',','.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="text-end py-3 fw-bold text-muted">Total Pembayaran</td>
                                    <td class="pe-4 text-end py-3 fs-5 fw-bold text-success">
                                        Rp <?= number_format($order['total'],0,',','.') ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-truck me-2 text-primary"></i>Informasi Pengiriman</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.75rem;">Alamat Penerima</small>
                        <p class="mb-0 text-dark"><?= nl2br(esc($order['address'])) ?></p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.75rem;">Kontak</small>
                        <p class="mb-0 fw-bold"><i class="bi bi-whatsapp text-success me-1"></i> <?= esc($order['phone_number']) ?></p>
                    </div>
                    
                    <div>
                        <small class="text-muted d-block text-uppercase fw-bold mb-2" style="font-size: 0.75rem;">Metode Pembayaran</small>
                        
                        <?php 
                            $pm = $order['payment_method']; 
                            $rek_detail = '';
                            $rek_logo = 'bi-credit-card-2-front'; 

                            if ($pm == 'BCA') {
                                $rek_detail = 'BCA <span class="fw-bold">001001001</span> a.n Admin';
                            } elseif ($pm == 'BNI') {
                                $rek_detail = 'BNI <span class="fw-bold">002002002</span> a.n Admin';
                            } elseif ($pm == 'Mandiri') {
                                $rek_detail = 'Mandiri <span class="fw-bold">003003003</span> a.n Admin';
                            } elseif ($pm == 'Dana') {
                                $rek_detail = 'DANA <span class="fw-bold">08123456789</span> a.n Admin';
                                $rek_logo = 'bi-phone';
                            } else {
                                $rek_detail = $pm; 
                            }
                        ?>

                        <div class="alert alert-primary bg-opacity-10 border border-primary d-flex align-items-center mb-0">
                            <i class="bi <?= $rek_logo ?> fs-3 me-3 text-primary"></i>
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Silakan Transfer ke:</small>
                                <div class="text-dark"><?= $rek_detail ?></div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-receipt me-2 text-primary"></i>Bukti Pembayaran</h6>
                </div>
                <div class="card-body">
                    
                    <?php if (!empty($order['payment_proof'])): ?>
                        <div class="mb-3 text-center bg-light p-3 rounded border">
                            <a href="/<?= esc($order['payment_proof']) ?>" target="_blank">
                                <img src="/<?= esc($order['payment_proof']) ?>" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                            </a>
                            <div class="mt-2 text-muted small fst-italic">Klik gambar untuk memperbesar</div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning small mb-3">
                            <i class="bi bi-info-circle me-1"></i> Bukti pembayaran belum diunggah.
                        </div>
                    <?php endif; ?>

                    <?php if ($order['status'] == 'pending' || $order['status'] == 'rejected' || $order['status'] == 'ditolak'): ?>
                        <form action="/user/order/upload-proof/<?= $order['id'] ?>" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Upload Bukti Baru</label>
                                <input type="file" name="payment_proof" class="form-control form-control-sm" accept="image/*" required>
                                <div class="form-text small">Format: JPG, PNG. Max 2MB.</div>
                            </div>
                            <button class="btn btn-primary w-100">
                                <i class="bi bi-upload me-2"></i> Unggah Sekarang
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-success d-flex align-items-center mb-0">
                            <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                            <div>
                                <strong>Terima Kasih!</strong><br>
                                <small>Pembayaran sedang diproses/sudah diterima.</small>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div> 
    </div>

    <div class="mt-4">
        <a href="/user/orders" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Pesanan
        </a>
    </div>

</div>