<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fa; }
        .cart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .product-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <h3 class="fw-bold mb-4">🛒 Keranjang Belanja</h3>

    <?php if (!empty($items)): ?>
    
        <div class="cart-card mb-4">
            <?php foreach ($items as $it): ?>
                <div class="row mb-3 align-items-center">

                    <div class="col-2">
                        <?php if (!empty($it['product']['image'])): ?>
                            <img src="/uploads/<?= $it['product']['image'] ?>" class="product-img">
                        <?php else: ?>
                            <div class="product-img bg-secondary text-white d-flex justify-content-center align-items-center">
                                No Image
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-6">
                        <h5 class="mb-1"><?= $it['product']['name'] ?></h5>
                        <p class="text-muted mb-1">Ukuran: <?= $it['size'] ?></p>
                        <p class="text-muted">Jumlah: <?= $it['qty'] ?></p>
                    </div>

                    <div class="col-4 text-end">
                        <strong>Rp <?= number_format($it['product']['price'], 0, ',', '.') ?></strong>
                    </div>

                </div>
                <hr>
            <?php endforeach; ?>
        </div>

        <div class="text-end">
            <form action="/cart/checkout" method="post">
                <button class="btn btn-success btn-lg">
                    💳 Bayar Sekarang
                </button>
            </form>
        </div>

    <?php else: ?>

        <div class="alert alert-warning text-center p-4">
            Keranjang masih kosong.
        </div>

    <?php endif; ?>

</div>

</body>
</html>
