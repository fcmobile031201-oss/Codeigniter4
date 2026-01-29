<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Panel - HOKAZSHOES</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { 
            background: #f8f9fa; 
            overflow-x: hidden; 
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #2bb673, #1fa05a);
            color: #fff;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease; 
        }

        .sidebar .nav-link { 
            color: rgba(255,255,255,0.9); 
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.2);
        }

        .sidebar-brand {
            font-weight: 800;
            font-size: 1.2rem;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        /* --- MAIN CONTENT STYLE --- */
        .main-content {
            margin-left: 250px; 
            transition: all 0.3s ease;
            width: calc(100% - 250px);
        }

        /* --- FITUR BARU: COLLAPSED MODE --- */
        .sidebar.toggled {
            margin-left: -250px;
        }
        .main-content.toggled {
            margin-left: 0;
            width: 100%;
        }

        /* --- OVERLAY (Khusus HP) --- */
        .overlay {
            display: none;
            position: fixed;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            opacity: 0;
            transition: all 0.5s ease-in-out;
        }
        .overlay.active {
            display: block;
            opacity: 1;
        }

        /* --- RESPONSIVE MOBILE (< 768px) --- */
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .main-content { margin-left: 0; width: 100%; }
            .sidebar.mobile-show { margin-left: 0; }
        }
    </style>
</head>

<body>

<div class="overlay" id="overlay"></div>

<nav id="sidebar" class="sidebar">
    <div class="sidebar-brand">
        MENU
    </div>

    <ul class="nav flex-column px-2">
        <li class="nav-item">
            <a href="/user/dashboard" class="nav-link d-flex align-items-center">
                <i class="bi bi-house-door-fill me-3"></i> <span>Beranda</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/user/cart" class="nav-link d-flex align-items-center">
                <i class="bi bi-cart-fill me-3"></i> <span>Keranjang</span>
                
                <span class="badge bg-white text-success ms-auto rounded-pill" id="total-keranjang">
                    <?= $cart_count ?? 0 ?>
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/user/orders" class="nav-link d-flex align-items-center">
                <i class="bi bi-receipt me-3"></i> <span>Pesanan Saya</span>
            </a>
        </li>
        <hr class="text-white opacity-25 my-3">
        <li class="nav-item">
            <a href="/logout" class="nav-link d-flex align-items-center text-warning">
                <i class="bi bi-box-arrow-right me-3"></i> <span>Keluar</span>
            </a>
        </li>
    </ul>
</nav>


<div class="main-content" id="mainContent">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3 py-3 sticky-top">
        <div class="container-fluid p-0">
            
            <button type="button" id="sidebarCollapse" class="btn btn-success text-white me-3">
                <i class="bi bi-list fs-5"></i>
            </button>

            <span class="navbar-brand fw-bold text-success me-auto">
                HOKAZSHOEES
            </span>

            <div class="d-flex align-items-center">
                <div class="text-end me-2">
                    
                    <small class="text-muted d-none d-sm-block">Selamat datang,</small>
                    
                    <span class="fw-bold text-dark d-block" style="font-size: 0.9rem;">
                        <?= esc($content_data['user_name'] ?? session()->get('name') ?? 'User') ?>
                    </span>
                </div>

                <div class="bg-light rounded-circle p-2 ms-2 text-success">
                    <i class="bi bi-person-fill fs-5"></i>
                </div>
            </div>
            </div>
    </nav>

    <div class="p-4">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($content)) echo $content; ?>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // --- SCRIPT TOGGLE SIDEBAR (Bawaan) ---
    document.addEventListener("DOMContentLoaded", function(event) {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const overlay = document.getElementById('overlay');
        const btnCollapse = document.getElementById('sidebarCollapse');

        btnCollapse.addEventListener('click', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.toggle('toggled');
                mainContent.classList.toggle('toggled');
            } else {
                sidebar.classList.toggle('mobile-show');
                overlay.classList.toggle('active');
            }
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('mobile-show');
            overlay.classList.remove('active');
        });
    });

    // --- SCRIPT UPDATE KERANJANG REAL-TIME (AJAX) ---
    $(document).ready(function() {
        
        // Event listener saat tombol keranjang (class .btn-add-cart) diklik
        $(document).on('click', '.btn-add-cart', function(e) {
            e.preventDefault();

            var btn = $(this);
            var productId = btn.data('id'); // Mengambil data-id=".."
            
            // Mencari dropdown size yang satu grup dengan tombol ini
            var sizeDipilih = btn.closest('.product-card').find('.size-pilihan').val(); 
            // NOTE: Pastikan di view produk, input select size punya class 'size-pilihan'

            // Validasi Input
            if(sizeDipilih === "" || sizeDipilih === undefined) {
                alert("Harap pilih ukuran sepatu terlebih dahulu!");
                return;
            }

            // Ubah tombol jadi loading (Opsional)
            var originalText = btn.html();
            btn.html('<i class="bi bi-hourglass-split"></i>');
            btn.prop('disabled', true);

            // Kirim data ke Controller
            $.ajax({
                url: '/cart/add', // Sesuaikan dengan Routes Anda
                method: 'POST',
                data: {
                    product_id: productId,
                    size: sizeDipilih,
                    // CSRF Token CodeIgniter 4 (Penting utk keamanan)
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>' 
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // 1. Update Angka di Sidebar (Tanpa Refresh)
                        $('#total-keranjang').text(response.total_item);
                        
                        // Efek kedip supaya user sadar
                        $('#total-keranjang').fadeOut(100).fadeIn(100);

                        // 2. Jika Anda mengimplementasikan update menu keranjang (Partial View)
                        if(response.html_keranjang) {
                            $('#mini-cart-container').html(response.html_keranjang);
                        }

                        alert("Berhasil ditambahkan ke keranjang!");
                    } else {
                        alert("Gagal: " + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", xhr.responseText);
                    alert("Terjadi kesalahan sistem. Coba refresh halaman.");
                },
                complete: function() {
                    // Kembalikan tombol seperti semula
                    btn.html(originalText);
                    btn.prop('disabled', false);
                }
            });
        });
    });
</script>

</body>
</html>