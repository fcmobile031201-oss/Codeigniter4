<?= $this->include('admin/layout/header'); ?>

<div class="container mt-4">
    <h3 class="fw-bold mb-3">Edit Produk</h3>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                <div><?= $e ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/admin/products/update/<?= $product['id']; ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="name" value="<?= esc(old('name', $product['name'])) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $product['description'])) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="price" value="<?= esc(old('price', $product['price'])) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stock" value="<?= esc(old('stock', $product['stock'])) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ukuran</label>
            <input type="text" name="sizes" value="<?= esc(old('sizes', $product['sizes'])) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Baru (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <?php if ($product['image']): ?>
            <p>Gambar saat ini:</p>
            <img src="/uploads/<?= esc($product['image']); ?>" width="100">
        <?php endif; ?>

        <br><br>
        <button class="btn btn-warning">Update</button>
        <a href="/admin/products" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?= $this->include('admin/layout/footer'); ?>
