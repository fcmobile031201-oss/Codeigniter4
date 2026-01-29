<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hokazshoes - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f3f6fa;
        }
        /* ... (CSS lainnya tetap sama) ... */
        .navbar-brand {
            font-size: 28px;
            font-weight: bold;
            color: #0d6efd !important;
        }

        .top-btn {
            margin-left: 10px;
            border-radius: 8px;
            padding: 6px 14px;
        }

        .product-card {
            border-radius: 18px;
            overflow: hidden;
            transition: 0.3s;
            background: white;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .product-img {
            background: #e9eef5;
            height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 18px;
        }

        .btn-buy {
            background: #0d6efd;
            color: white;
            border-radius: 8px;
        }

        .btn-cart {
            border-radius: 8px;
        }
    </style>

</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm px-4 py-3">
    <a class="navbar-brand" href="/">Hokazshoes</a>

    <div>
        <a href="<?= base_url('login') ?>" class="btn btn-outline-primary top-btn">Masuk</a>
        <a href="<?= base_url('register') ?>" class="btn btn-outline-success top-btn">Daftar</a>
    </div>
</nav>


<div class="container mt-5">
    <div class="row g-4">

        <?php if (!empty($products)): ?>
            <?php foreach ($products as $b): ?>
                
                <div class="col-md-4">

                    <div class="card product-card">

                        
                            <?php if ($b['image']): ?>
                                <img src="<?= base_url('uploads/' . $b['image']); ?>" 
                                    class="product-img" 
                                    style="object-fit: cover; width:100%; height:250px;">
                            <?php else: ?>
                                <div class="product-img">No Image</div>
                            <?php endif; ?>
                        </a>

                        <div class="card-body">

                            <h5 class="fw-bold">
                                <a href="/product/<?= $b['id'] ?>" 
                                   class="text-dark text-decoration-none">
                                    <?= $b['name']; ?>
                                </a>
                            </h5>

                            <p class="text-muted mb-1">Rp <?= number_format($b['price'], 0, ',', '.'); ?></p>
                            <p class="mb-2">Stok: <?= $b['stock']; ?></p>

                            <label class="small">Pilih Ukuran</label>
                            <select class="form-control mb-3">
                                <?php foreach (explode(",", $b['sizes']) as $size): ?>
                                    <option><?= $size ?></option>
                                <?php endforeach; ?>
                            </select>

                            <div class="d-flex gap-2">
                                <a href="<?= base_url('login') ?>" class="btn btn-buy w-50">Beli Sekarang</a>
                                <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary btn-cart w-50">🛒</a>
                            </div>

                        </div>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="alert alert-info">Belum ada produk tersedia saat ini.</div>
        <?php endif; ?>

    </div>

    <div class="d-flex justify-content-center mt-5">
        <?= $pager->links('default', 'my_pagination') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>