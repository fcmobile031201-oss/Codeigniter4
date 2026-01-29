<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang - HokazShoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Edit Barang</h3>

    <form action="/admin/update/<?= $barang['id'] ?>" method="post" enctype="multipart/form-data">


        <div class="mb-3">
            <label>Nama Sepatu</label>
            <input type="text" name="name" class="form-control" value="<?= $barang['name'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" value="<?= $barang['price'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" value="<?= $barang['stock'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Ukuran</label>
            <input type="text" name="sizes" class="form-control" value="<?= $barang['sizes'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Gambar Lama</label><br>
            <img src="/uploads/<?= $barang['image'] ?>" width="100"><br><br>

            <label>Ganti Gambar (jika perlu)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="/admin/dashboard" class="btn btn-secondary">Kembali</a>

    </form>

</div>

</body>
</html>
