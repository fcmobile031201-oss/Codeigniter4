<?php if (!empty($items)): ?>
    <div class="mini-cart-list">
        <?php foreach ($items as $it): 
            $p = $it['product'] ?? null;
            if (!$p) continue;
            $subtotal = $p['price'] * $it['qty'];
        ?>
            <div class="d-flex align-items-center mb-2" style="gap:10px;">
                <img src="<?= base_url('uploads/' . ($p['image'] ?? 'default.jpg')) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
                <div style="flex:1;">
                    <div style="font-weight:600"><?= esc($p['name']) ?></div>
                    <div style="font-size:12px;color:#666">Uk: <?= esc($it['size']) ?> · Qty: <?= esc($it['qty']) ?></div>
                </div>
                <div style="font-weight:600">Rp <?= number_format($subtotal,0,',','.') ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-2">
        <a href="<?= site_url('cart') ?>" class="btn btn-sm btn-primary w-100">Lihat Keranjang</a>
    </div>
<?php else: ?>
    <div class="text-center text-muted">Keranjang kosong</div>
<?php endif; ?>
