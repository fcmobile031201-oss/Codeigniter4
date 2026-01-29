<?= $this->include('admin/layout/header'); ?>

<div class="container mt-4">
    <h3 class="fw-bold mb-3">Tambah Produk</h3>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                <div><?= $e ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/admin/products/store" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="name" value="<?= old('name') ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3"><?= old('description') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="price" value="<?= old('price') ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stock" value="<?= old('stock') ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ukuran (pisahkan koma, contoh: 39,40,41)</label>
            <input type="text" name="sizes" value="<?= old('sizes') ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Produk</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="/admin/products" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?= $this->include('admin/layout/footer'); ?>
