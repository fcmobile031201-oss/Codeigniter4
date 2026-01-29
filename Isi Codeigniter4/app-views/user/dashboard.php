<style>
/* ------------------------------------------- */
/* STYLE ANDA (Product Card Styling) */
/* ------------------------------------------- */
.product-card {
    transition: .25s ease;
    border-radius: 10px;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.product-img-box {
    width: 100%;
    height: 150px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #fff;
    overflow: hidden;
    border-radius: 8px;
}

.product-img-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
</style>

<div class="container-fluid mt-3">

    <div class="row">

        <?php 
        // CEK APAKAH ADA PRODUK YANG DIKIRIM DARI CONTROLLER
        if (!empty($products)): 
        ?>
            <?php foreach ($products as $p): ?>
            <?php $sizes = array_filter(array_map('trim', explode(',', $p['sizes']))); ?>

            <div class="col-6 col-md-4 mb-4">
                <div class="card product-card shadow-sm border-0 h-100">

                    <div class="product-img-box">
                        <?php if($p['image']): ?>
                            <img src="<?= base_url('uploads/' . esc($p['image'])) ?>">
                        <?php endif; ?>
                    </div>

                    <div class="card-body">
                        <h6 class="fw-bold mb-1"><?= esc($p['name']) ?></h6>
                        <p class="text-primary fw-semibold mb-2">
                            Rp <?= number_format($p['price'], 0, ',', '.') ?>
                        </p>

                        <div class="d-flex gap-2 mb-2">
                            <select class="form-select form-select-sm product-size" style="width:90px;" required>
                                <option disabled selected>Pilih</option>
                                <?php foreach ($sizes as $s): ?>
                                    <option value="<?= esc($s) ?>"><?= esc($s) ?></option>
                                <?php endforeach; ?>
                            </select>

                            <button 
                                class="btn btn-outline-success btn-sm add-to-cart-btn"
                                data-id="<?= $p['id'] ?>"
                            >
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </div>

                        <a 
                            href="#" 
                            class="btn btn-primary btn-sm w-100 direct-buy-btn"
                            data-id="<?= $p['id'] ?>"
                        >
                            Beli Sekarang
                        </a>
                    </div>

                </div>
            </div>

            <?php endforeach; ?> 
            
        <?php else: ?> 
             <div class="alert alert-info">Belum ada produk tersedia saat ini.</div>
        <?php endif; ?> </div>
    
    <div class="d-flex justify-content-center mt-4">
        <?= $pager->links('default', 'my_pagination') ?>
    </div>
</div>

<script>
/* ------------------------------------------- */
/* SCRIPT ANDA (AJAX Logic for Cart & Direct Buy) */
/* ------------------------------------------- */

// Logic untuk tombol Beli Langsung
document.querySelectorAll(".direct-buy-btn").forEach(btn => {
    btn.addEventListener("click", function(e) {
        e.preventDefault(); 
        
        let card = this.closest(".card");
        let sizeSelect = card.querySelector(".product-size");
        let size = sizeSelect.value;
        let productId = this.dataset.id;

        if (!size || size === "Pilih") {
            alert("Pilih ukuran terlebih dahulu untuk pembelian langsung!");
            return;
        }

        // Redirect user
        window.location.href = `<?= base_url('user/directBuy') ?>/${productId}?size=${size}&qty=1`;
    });
});

// tombol keranjang menjadi AJAX
document.querySelectorAll(".add-to-cart-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        let productId = this.dataset.id;
        let card = this.closest(".card");
        let sizeSelect = card.querySelector(".product-size");
        let size = sizeSelect.value;

        if (!size || size === "Pilih") {
            alert("Pilih ukuran terlebih dahulu!");
            return;
        }

        // Kirim AJAX ke server
        fetch("<?= base_url('user/cart/add') ?>", { 
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `product_id=${productId}&size=${size}&qty=1`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                updateCartCount();
                alert("Produk berhasil ditambahkan ke keranjang!");
            } else {
                alert("Gagal: " + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Terjadi kesalahan saat menambahkan ke keranjang.");
        });
    });
});

// update jumlah keranjang realtime
function updateCartCount() {
    fetch("<?= base_url('user/cartCount') ?>")
        .then(res => res.json())
        .then(data => {
            let el = document.getElementById("cartCount");
            if (el) {
                el.innerText = data.count;
            }
        })
        .catch(error => {
             console.error('Error fetching cart count:', error);
        });
}
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">