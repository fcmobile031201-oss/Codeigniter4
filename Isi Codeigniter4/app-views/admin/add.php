<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang - HokazShoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Tambah Barang</h3>

    <form action="/admin/create" method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Nama Sepatu</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Ukuran (contoh: 39, 40, 41)</label>
            <input type="text" name="sizes" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="/admin/dashboard" class="btn btn-secondary">Kembali</a>

    </form>

</div>

</body>
</html>
