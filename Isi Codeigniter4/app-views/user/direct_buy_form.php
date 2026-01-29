<style>
    /* Styling Radio Button & Layout Responsif */
    .payment-option-label {
        display: block;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 10px;
    }
    .btn-check:checked + .payment-option-label {
        border-color: #198754;
        background-color: #f0fff4;
        box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.2);
    }
    .btn-check:checked + .payment-option-label .check-icon {
        display: inline-block;
    }
    .check-icon { display: none; }
    
    /* Mobile First Order */
    @media (max-width: 768px) {
        .checkout-container {
            display: flex;
            flex-direction: column-reverse; /* Form di bawah, Ringkasan di atas saat HP */
        }
        .order-summary-col {
            margin-bottom: 20px;
        }
    }
</style>

<div class="container-fluid">
    <h4 class="mb-4 fw-bold">Checkout — Beli Langsung</h4>

    <div class="row checkout-container">
        
        <div class="col-12 col-md-7">

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Informasi Pengiriman</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="<?= base_url('user/processDirectBuy') ?>" method="post">
                        <?= csrf_field() ?>

                        <input type="hidden" name="product_id" value="<?= esc($item['id']) ?>">
                        <input type="hidden" name="qty" value="<?= esc($qty) ?>">
                        <input type="hidden" name="size" value="<?= esc($size) ?>">
                        <input type="hidden" name="price" value="<?= esc($item['price']) ?>">
                        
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
                    <h5 class="card-title fw-bold mb-4 text-dark">Ringkasan Pembelian</h5>
                    
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <div class="me-3">
                            <img src="<?= base_url('uploads/' . esc($item['image'] ?? 'default.jpg')) ?>" 
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;" class="border bg-white">
                        </div>

                        <div>
                            <h6 class="mb-1 fw-bold text-dark"><?= esc($item['name']) ?></h6>
                            <div class="text-muted small mb-1">
                                Size: <?= esc($size) ?> &bull; <b>Qty: <?= esc($qty) ?></b>
                            </div>
                            <?php $subtotal = $item['price'] * $qty; ?>
                            <div class="fw-bold text-primary">
                                Rp <?= number_format($subtotal, 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-bold text-dark">Total Tagihan</span>
                            <span class="fs-4 fw-bold text-success">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                        </div>
                        <small class="text-muted d-block text-end mt-1">*Sudah termasuk pajak & biaya layanan</small>
                    </div>

                </div>
            </div>
            
            <div class="mt-3 text-center text-muted small">
                <i class="bi bi-shield-lock-fill me-1"></i> Transaksi Aman & Terenkripsi
            </div>
        </div>
    </div>
</div>