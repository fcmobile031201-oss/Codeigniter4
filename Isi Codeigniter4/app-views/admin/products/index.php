<?= $this->include('admin/layout/header'); ?>

<div class="container mt-4">
    <h3 class="fw-bold mb-3">Daftar Produk</h3>

    <a href="/admin/products/create" class="btn btn-primary mb-3">Tambah Produk</a>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                <div><?= $e ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Ukuran</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (! empty($products) && is_array($products)): ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?php if ($p['image']): ?>
                                <img src="/uploads/<?= esc($p['image']); ?>" width="60" alt="<?= esc($p['name']); ?>">
                            <?php else: ?>
                                Tidak ada
                            <?php endif; ?>
                        </td>
                        <td><?= esc($p['name']); ?></td>
                        <td>Rp <?= number_format($p['price'],0,',','.'); ?></td>
                        <td><?= esc($p['stock']); ?></td>
                        <td><?= esc($p['sizes']); ?></td>
                        <td>
                            <a href="/admin/products/edit/<?= $p['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="/admin/products/delete/<?= $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">Belum ada produk.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->include('admin/layout/footer'); ?>
