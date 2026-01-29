<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $order['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 0; }
        }

        .invoice-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
            border: 1px solid #DDD;
        }

        h2, h4 { margin: 0; }
    </style>
</head>
<body class="bg-light">

<div class="invoice-box mt-4 p-4">
    
    <div class="d-flex justify-content-between">
        <h2 class="text-success fw-bold">TOKO SEPATU HOKAZSHOES</h2>
        <h4 class="text-muted">Invoice #<?= $order['id'] ?></h4>
    </div>

    <hr>

    <h5 class="mb-1">Data Pembeli</h5>
    <p class="mb-0"><strong>Nama:</strong> <?= esc($order['user_name']) ?></p>
    <p><strong>Tanggal:</strong> <?= $order['created_at'] ?></p>

    <hr>

    <h5 class="mb-3">Daftar Barang</h5>

    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>Nama Barang</th>
                <th>Ukuran</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= esc($item['product_name']) ?></td>
                <td><?= esc($item['size']) ?></td>
                <td><?= esc($item['qty']) ?></td>
                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($item['qty'] * $item['price'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end">
        <h4>Total: 
            <span class="text-success fw-bold">
                Rp <?= number_format($order['total'], 0, ',', '.') ?>
            </span>
        </h4>
    </div>

    <hr>

    <p class="text-center text-muted">Terima kasih telah berbelanja di HOKAZSHOES</p>

    <div class="text-center no-print mt-3">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print Invoice
        </button>
    </div>

</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>
