<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - HOKAZSHOES</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { 
            background: #f1f5f9; 
            overflow-x: hidden; 
        }

        /* --- WRAPPER UTAMA --- */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            transition: all 0.3s ease;
        }

        /* --- SIDEBAR STYLE --- */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            background: linear-gradient(180deg, #2bb673, #1fa05a);
            color: #fff;
            min-height: 100vh;
            transition: all 0.3s ease;
            z-index: 1050; /* Z-Index tinggi agar di atas konten */
        }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 5px;
            font-weight: 500;
            transition: 0.2s;
        }
        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.1);
        }
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: #fff;
            font-weight: bold;
        }

        /* --- CONTENT AREA --- */
        #page-content-wrapper {
            width: 100%;
            flex-grow: 1;
        }
        .content { padding: 20px; }
        
        .topbar { 
            background: #fff; 
            padding: 15px 20px; 
            border-bottom: 1px solid #e9ecef; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        /* --- RESPONSIVE LOGIC (HP) --- */
        @media (max-width: 768px) {
            /* 1. Sembunyikan Sidebar di Kiri */
            #sidebar-wrapper {
                margin-left: -260px;
                position: fixed; 
                height: 100%;
            }
            
            /* 2. Saat Toggled (Aktif), geser ke 0 (Muncul) */
            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
            }

            /* 3. Overlay Gelap */
            #overlay {
                display: none;
                position: fixed;
                width: 100vw; height: 100vh;
                background: rgba(0,0,0,0.5);
                z-index: 1040; /* Di bawah sidebar, di atas konten */
                top: 0; left: 0;
            }
            #wrapper.toggled #overlay {
                display: block; 
            }
        }
    </style>
</head>
<body>

<div id="overlay"></div>

<div id="wrapper">

    <div id="sidebar-wrapper">
        <div class="sidebar-heading py-4 border-bottom border-white border-opacity-25 position-relative">
            <div class="text-center">
                <h5 class="mb-0 fw-bold tracking-wide">HOKAZSHOES</h5>
                <small class="text-white-50">Admin Panel</small>
            </div>
            
            <button class="btn btn-link text-white position-absolute top-0 end-0 mt-2 me-2 d-md-none" id="sidebar-close">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>
        
        <div class="p-3">
            <ul class="nav flex-column sidebar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string()==='admin/barang')? 'active':'' ?>" href="<?= base_url('admin/barang') ?>">
                        <i class="bi bi-box-seam me-2"></i> Data Barang
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string()==='admin/akun')? 'active':'' ?>" href="<?= base_url('admin/akun') ?>">
                        <i class="bi bi-people-fill me-2"></i> Kelola Akun
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string()==='admin/konfirmasi')? 'active':'' ?>" href="<?= base_url('admin/konfirmasi') ?>">
                        <i class="bi bi-receipt-cutoff me-2"></i> Konfirmasi Pesanan
                    </a>
                </li>

                <hr class="text-white-50 my-3">
                
                <li class="nav-item">
                    <a class="nav-link text-warning" href="<?= base_url('admin/logout') ?>">
                        <i class="bi bi-box-arrow-left me-2"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div id="page-content-wrapper">
        
        <nav class="topbar d-flex justify-content-between align-items-center">
            
            <button class="btn btn-outline-secondary border-0 d-md-none" id="menu-toggle">
                <i class="bi bi-list fs-3"></i>
            </button>

            <div class="d-none d-md-block fw-bold text-secondary">Dashboard Admin</div>

            <div class="d-flex align-items-center ms-auto"> <div class="text-end me-2">
                    <small class="d-block text-muted" style="font-size:10px; line-height:1;">Login Sebagai</small>
                    <span class="fw-bold text-dark" style="font-size:14px;">Administrator</span>
                </div>
                
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                    <i class="bi bi-person-fill fs-5"></i>
                </div>
            </div>
        </nav>

        <div class="content">
            <?php
                if (isset($content)) {
                    echo $content;
                } else {
                    echo '
                    <div class="alert alert-light border shadow-sm text-center py-5 mt-4">
                        <i class="bi bi-grid fs-1 text-success mb-3 d-block"></i>
                        <h4 class="fw-bold">Selamat Datang di Admin Panel</h4>
                        <p class="text-muted">Silakan pilih menu di sebelah kiri untuk mengelola data toko.</p>
                    </div>';
                }
            ?>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    var wrapper = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");
    var closeButton = document.getElementById("sidebar-close"); // Tombol X baru
    var overlay = document.getElementById("overlay");

    // Fungsi Toggle Class
    function toggleMenu() {
        wrapper.classList.toggle("toggled");
    }

    // 1. Klik Tombol Garis Tiga (Buka)
    toggleButton.onclick = function(e) {
        e.preventDefault();
        toggleMenu();
    };

    // 2. Klik Tombol X di dalam Sidebar (Tutup)
    closeButton.onclick = function(e) {
        e.preventDefault();
        toggleMenu();
    };

    // 3. Klik Layar Gelap/Overlay (Tutup)
    overlay.onclick = function(e) {
        e.preventDefault();
        toggleMenu();
    };
</script>

</body>
</html>