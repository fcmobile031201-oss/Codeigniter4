<div class="container-fluid">
  
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Daftar Barang</h4>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
      <i class="bi bi-plus-lg"></i> Tambah Barang
    </button>
  </div>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?= session()->getFlashdata('success') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="table-responsive d-none d-md-block shadow-sm rounded">
    <table class="table table-hover align-middle mb-0 bg-white">
      <thead class="table-light">
        <tr>
          <th>Produk</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($products as $p): ?>
        <tr>
          <td>
            <div class="d-flex align-items-center">
              <?php if($p['image']): ?>
                <img src="/uploads/<?= $p['image'] ?>" width="50" height="50" class="rounded object-fit-cover me-2">
              <?php else: ?>
                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">IMG</div>
              <?php endif; ?>
              <span class="fw-bold"><?= esc($p['name']) ?></span>
            </div>
          </td>
          <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
          <td>
            <span class="badge bg-secondary"><?= $p['stock'] ?> Pcs</span>
          </td>
          <td>
            <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>">
               Edit
            </button>
            <a href="/admin/barang/delete/<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
               Hapus
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="d-block d-md-none">
    <?php foreach($products as $p): ?>
      <div class="card mb-3 shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex">
            <div class="flex-shrink-0 me-3">
              <?php if($p['image']): ?>
                <img src="/uploads/<?= $p['image'] ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">No IMG</div>
              <?php endif; ?>
            </div>

            <div class="flex-grow-1">
              <h6 class="fw-bold mb-1"><?= esc($p['name']) ?></h6>
              <div class="text-success fw-bold mb-1">Rp <?= number_format($p['price'],0,',','.') ?></div>
              <div class="text-muted small mb-2">Stok: <?= $p['stock'] ?> | Ukuran: <?= esc($p['sizes'] ?? '-') ?></div>
            </div>
          </div>
          
          <div class="d-flex gap-2 mt-3 pt-2 border-top">
            <button class="btn btn-warning flex-fill btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>">
              Edit Data
            </button>
            <a href="/admin/barang/delete/<?= $p['id'] ?>" class="btn btn-danger flex-fill btn-sm" onclick="return confirm('Yakin hapus?')">
              Hapus
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</div>


<?php foreach ($products as $p): ?>
<div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"> <form action="/admin/barang/update/<?= $p['id'] ?>" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Edit Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="old_image" value="<?= $p['image'] ?>">
        
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input name="name" class="form-control" value="<?= esc($p['name']) ?>" required>
        </div>
        <div class="row">
            <div class="col-6 mb-3">
              <label class="form-label">Harga</label>
              <input name="price" type="number" class="form-control" value="<?= $p['price'] ?>" required>
            </div>
            <div class="col-6 mb-3">
              <label class="form-label">Stok</label>
              <input name="stock" type="number" class="form-control" value="<?= $p['stock'] ?>" required>
            </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Ukuran</label>
          <input name="sizes" class="form-control" value="<?= esc($p['sizes'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Ganti Gambar (Opsional)</label>
          <input name="image" type="file" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="/admin/barang/save" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Tambah Barang Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Produk</label>
          <input name="name" class="form-control" required placeholder="Contoh: Sepatu Nike">
        </div>
        <div class="row">
            <div class="col-6 mb-3">
              <label class="form-label">Harga (Rp)</label>
              <input name="price" type="number" class="form-control" required>
            </div>
            <div class="col-6 mb-3">
              <label class="form-label">Stok Awal</label>
              <input name="stock" type="number" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Ukuran</label>
          <input name="sizes" class="form-control" placeholder="Contoh: 40, 41, 42">
        </div>
        <div class="mb-3">
          <label class="form-label">Foto Produk</label>
          <input name="image" type="file" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-success">Simpan Barang</button>
      </div>
    </form>
  </div>
</div>