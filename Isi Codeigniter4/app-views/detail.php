<!DOCTYPE html>
<html>
<head>
    <title><?= $product['name'] ?> - HokazShoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="row">

        <!-- GAMBAR PRODUK -->
        <div class="col-md-6">
            <img src="/uploads/<?= $product['image'] ?>" class="img-fluid rounded shadow">
        </div>

        <!-- DETAIL -->
        <div class="col-md-6">
            <h2 class="fw-bold"><?= $product['name'] ?></h2>

            <h4 class="text-danger">Rp <?= number_format($product['price']) ?></h4>
            <p class="text-muted mb-1">Stock: <?= $product['stock'] ?></p>

            <p><b>Ukuran tersedia:</b> <?= $product['sizes'] ?></p>

            <div class="mt-3">
                <a href="/cart/buy-now/<?= $product['id'] ?>" class="btn btn-warning btn-lg mb-2">Beli Sekarang</a>
                <form action="/cart/add" method="post" class="d-inline">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button class="btn btn-primary btn-lg">Tambah ke Keranjang</button>
                </form>
            </div>

            <a href="/" class="d-block mt-4">← Kembali ke Beranda</a>
        </div>

    </div>

</div>

</body>
</html>
