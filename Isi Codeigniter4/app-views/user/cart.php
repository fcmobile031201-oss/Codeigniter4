<div class="container-fluid">
    <h4 class="mb-4 fw-bold">Keranjang Belanja</h4>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(empty($items)): ?>
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <p class="mt-3 text-muted">Keranjang masih kosong.</p>
            
            <a href="<?= base_url('user/dashboard') ?>" class="btn btn-success">Belanja Sekarang</a>
        </div>
    <?php else: ?>

        <div class="d-none d-md-flex row border-bottom pb-2 mb-3 fw-bold text-muted">
            <div class="col-md-4">Produk</div>
            <div class="col-md-2">Harga</div>
            <div class="col-md-3">Jumlah</div>
            <div class="col-md-2">Subtotal</div>
            <div class="col-md-1"></div>
        </div>

        <div class="cart-items">
            <?php foreach($items as $it): ?>
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            
                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <?php if($it['image']): ?>
                                            <img src="/uploads/<?= esc($it['image']) ?>" 
                                                 style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                                 style="width: 70px; height: 70px;">
                                                <small class="text-muted">No IMG</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark"><?= esc($it['product_name']) ?></h6>
                                        <span class="badge bg-light text-dark border">
                                            Size: <?= esc($it['size']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-2 mb-3 mb-md-0">
                                <small class="d-block d-md-none text-muted">Harga</small> 
                                <span>Rp <?= number_format($it['price'], 0, ',', '.') ?></span>
                            </div>

                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <form action="<?= base_url('user/cart/update/' . $it['id']) ?>" method="post">
                                    <div class="input-group input-group-sm" style="max-width: 130px;">
                                        <input type="number" name="qty" value="<?= $it['qty'] ?>" min="1" 
                                               class="form-control text-center">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="bi bi-check-lg"></i> Update
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-6 col-md-2 mb-3 mb-md-0 fw-bold text-success">
                                <small class="d-block d-md-none text-muted fw-normal">Subtotal</small> 
                                Rp <?= number_format($it['price'] * $it['qty'], 0, ',', '.') ?>
                            </div>

                            <div class="col-12 col-md-1 text-end text-md-center">
                                <a href="<?= base_url('user/cart/remove/' . $it['id']) ?>" 
                                   class="btn btn-sm btn-outline-danger w-100 w-md-auto"
                                   onclick="return confirm('Hapus item ini?')">
                                    <i class="bi bi-trash"></i> <span class="d-md-none">Hapus Item</span>
                                </a>
                            </div>

                        </div> </div> </div> <?php endforeach; ?>
        </div>

        <div class="card mt-4 border-0 shadow-sm bg-light">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <a href="<?= base_url('user/dashboard') ?>" class="text-decoration-none text-muted">
                            <i class="bi bi-arrow-left"></i> Lanjut Belanja
                        </a>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex flex-column flex-md-row justify-content-end align-items-center gap-3">
                            <div class="text-end">
                                <span class="text-muted d-block">Total Pembayaran</span>
                                <span class="fs-4 fw-bold text-success">
                                    Rp <?= number_format($total, 0, ',', '.') ?>
                                </span>
                            </div>
                            <a href="<?= base_url('user/checkout/form') ?>" class="btn btn-success btn-lg w-100 w-md-auto">
                                Checkout Sekarang <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>