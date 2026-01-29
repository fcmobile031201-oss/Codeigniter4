<style>
    /* Styling khusus untuk Radio Button Pembayaran */
    .payment-option-label {
        display: block;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 10px;
    }
    /* Saat dipilih */
    .btn-check:checked + .payment-option-label {
        border-color: #198754;
        background-color: #f0fff4;
        box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.2);
    }
    .btn-check:checked + .payment-option-label .check-icon {
        display: inline-block;
    }
    .check-icon { display: none; }
    
    /* Agar urutan responsif di HP (Mobile First) */
    @media (max-width: 768px) {
        .checkout-container {
            display: flex;
            flex-direction: column-reverse; /* Form alamat pindah ke bawah di HP */
        }
        .order-summary-col {
            margin-bottom: 20px;
        }
    }
</style>

<div class="container-fluid">
    <h4 class="mb-4 fw-bold">Checkout & Pembayaran</h4>

    <div class="row checkout-container">
        
        <div class="col-12 col-md-7">
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Informasi Pengiriman</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('user/processCheckout') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Nomor WhatsApp / Telepon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone"></i></span>
                                <input type="tel" name="phone_number" class="form-control border-start-0 ps-0" 
                                       required placeholder="0812xxxx (Pastikan aktif)"
                                       value="<?= esc(session()->get('phone') ?? '') ?>">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Alamat Lengkap Penerima</label>
                            <textarea name="address" class="form-control" rows="3" required 
                                      placeholder="Jalan, No Rumah, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos"><?= esc(session()->get('address') ?? '') ?></textarea>
                        </div>

                        <h5 class="mb-3 fw-bold text-dark"><i class="bi bi-wallet2 text-primary me-2"></i>Metode Pembayaran</h5>
                        <p class="text-muted small mb-3">Silakan transfer ke salah satu rekening berikut:</p>

                        <div class="mb-4">
                            
                            <input type="radio" class="btn-check" name="payment_method" id="pay_bca" value="BCA" required>
                            <label class="payment-option-label d-flex justify-content-between align-items-center" for="pay_bca">
                                <div>
                                    <span class="fw-bold d-block">Bank BCA</span>
                                    <small class="text-muted">No. Rek: 001001001 (Admin)</small>
                                </div>
                                <i class="bi bi-check-circle-fill text-success fs-5 check-icon"></i>
                            </label>

                            <input type="radio" class="btn-check" name="payment_method" id="pay_bni" value="BNI">
                            <label class="payment-option-label d-flex justify-content-between align-items-center" for="pay_bni">
                                <div>
                                    <span class="fw-bold d-block">Bank BNI</span>
                                    <small class="text-muted">No. Rek: 002002002 (Admin)</small>
                                </div>
                                <i class="bi bi-check-circle-fill text-success fs-5 check-icon"></i>
                            </label>

                            <input type="radio" class="btn-check" name="payment_method" id="pay_mandiri" value="Mandiri">
                            <label class="payment-option-label d-flex justify-content-between align-items-center" for="pay_mandiri">
                                <div>
                                    <span class="fw-bold d-block">Bank Mandiri</span>
                                    <small class="text-muted">No. Rek: 003003003 (Admin)</small>
                                </div>
                                <i class="bi bi-check-circle-fill text-success fs-5 check-icon"></i>
                            </label>

                            <input type="radio" class="btn-check" name="payment_method" id="pay_dana" value="Dana">
                            <label class="payment-option-label d-flex justify-content-between align-items-center" for="pay_dana">
                                <div>
                                    <span class="fw-bold d-block">DANA (E-Wallet)</span>
                                    <small class="text-muted">No. HP: 08123456789 (Admin)</small>
                                </div>
                                <i class="bi bi-check-circle-fill text-success fs-5 check-icon"></i>
                            </label>

                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-bold shadow-sm">
                            Buat Pesanan Sekarang <i class="bi bi-arrow-right-circle ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-5 order-summary-col">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4 text-dark">Ringkasan Belanja</h5>
                    
                    <div class="cart-scroll" style="max-height: 400px; overflow-y: auto;">
                        <?php foreach($items as $it): ?>
                            <div class="d-flex align-items-center mb-3 border-bottom pb-3">
                                <div class="me-3">
                                    <?php if($it['image']): ?>
                                        <img src="/uploads/<?= esc($it['image']) ?>" 
                                             style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;" class="border bg-white">
                                    <?php else: ?>
                                        <div class="bg-white border d-flex align-items-center justify-content-center rounded" 
                                             style="width: 70px; height: 70px;">
                                            <small class="text-muted" style="font-size:10px;">No IMG</small>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold text-dark"><?= esc($it['product_name']) ?></h6>
                                    <small class="text-muted d-block mb-1">
                                        Size: <?= esc($it['size']) ?> &bull; <b>Qty: <?= $it['qty'] ?></b>
                                    </small>
                                </div>

                                <div class="fw-bold text-dark">
                                    Rp <?= number_format($it['price'] * $it['qty'],0,',','.') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-3 pt-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-bold text-dark">Total Tagihan</span>
                            <span class="fs-4 fw-bold text-success">Rp <?= number_format($total,0,',','.') ?></span>
                        </div>
                    </div>

                </div>
            </div>
            
            <div class="mt-3 text-center text-muted small">
                <i class="bi bi-shield-lock-fill me-1"></i> Transaksi Aman & Terenkripsi
            </div>
        </div>

    </div>
</div>