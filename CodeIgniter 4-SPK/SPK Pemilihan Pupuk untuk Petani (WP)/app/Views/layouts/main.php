<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'SPK Pupuk WP' ?></title>
    <meta name="description" content="Sistem Pendukung Keputusan Pemilihan Pupuk - SPK WP">
    <meta name="author" content="Mahasiswa">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        body { 
            background-color: #f4fdf4; /* Very light green background */
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; 
            overflow-x: hidden; 
        }
        
        /* -----------------------
           TOP NAVBAR STYLES
        ------------------------ */
        .top-navbar { 
            background: #15803d; /* Dark Green */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); 
            padding: 0 15px; 
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand {
            font-weight: 800;
            color: #ffffff !important;
            letter-spacing: 0.5px;
            font-size: 1.4rem;
        }
        .navbar-nav .nav-item {
            margin: 0 2px;
        }
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            padding: 12px 18px !important;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .navbar-nav .nav-link:hover, .navbar-nav .nav-link.active {
            color: #15803d !important;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-toggler {
            outline: none !important;
        }

        /* -----------------------
           MAIN WRAPPER & CONTENT
        ------------------------ */
        .main-wrapper { 
            min-height: calc(100vh - 140px); 
            display: flex; 
            flex-direction: column; 
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 30px;
        }
        
        .content-area { 
            flex-grow: 1; 
            padding: 0 15px 30px 15px;
        }
        
        /* Utility Classes Custom Theme (Green/Fertilizer) */
        .text-indigo { color: #16a34a !important; } /* override indigo class with green */
        .bg-indigo { background-color: #16a34a !important; }
        .btn-indigo { background-color: #16a34a; color: white; border: none; }
        .btn-indigo:hover { background-color: #15803d; color: white; }
        .btn-outline-indigo { border-color: #16a34a; color: #16a34a; }
        .btn-outline-indigo:hover { background-color: #16a34a; color: white; }
        .badge-indigo { background-color: #16a34a; color: white; }

        /* Page header */
        .page-header {
            margin-bottom: 25px;
            border-bottom: 2px solid #bbf7d0;
            padding-bottom: 15px;
        }
    </style>
    
    <?= $this->renderSection('styles') ?>
</head>
<body>

    <?php 
        $uri = service('uri'); 
        $segment = $uri->getSegment(1); 
    ?>

    <nav class="navbar navbar-expand-lg top-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('/') ?>">
                <i class="fas fa-leaf mr-2 text-warning"></i> SPK PUPUK
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-toggle="collapse" data-target="#navbarNav">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a href="<?= base_url('/') ?>" class="nav-link <?= ($segment == '' || $segment == 'dashboard') ? 'active' : '' ?>">
                            <i class="fas fa-home mr-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($segment, ['pupuk', 'kriteria']) ? 'active' : '' ?>" href="#" id="masterDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-database mr-1"></i> Master Data
                        </a>
                        <div class="dropdown-menu border-0 shadow-sm mt-2" aria-labelledby="masterDropdown" style="border-radius: 8px;">
                            <a class="dropdown-item py-2 font-weight-bold" href="<?= base_url('pupuk') ?>"><i class="fas fa-seedling fa-fw mr-2" style="color: #16a34a;"></i> Data Pupuk</a>
                            <a class="dropdown-item py-2 font-weight-bold" href="<?= base_url('kriteria') ?>"><i class="fas fa-list-alt fa-fw mr-2" style="color: #16a34a;"></i> Kriteria & Bobot</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($segment, ['perhitungan', 'ranking', 'history']) ? 'active' : '' ?>" href="#" id="wpDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-calculator mr-1"></i> Perhitungan WP
                        </a>
                        <div class="dropdown-menu border-0 shadow-sm mt-2" aria-labelledby="wpDropdown" style="border-radius: 8px;">
                            <a class="dropdown-item py-2 font-weight-bold" href="<?= base_url('perhitungan') ?>"><i class="fas fa-calculator fa-fw mr-2" style="color: #16a34a;"></i> Hitung WP</a>
                            <a class="dropdown-item py-2 font-weight-bold" href="<?= base_url('ranking') ?>"><i class="fas fa-trophy fa-fw mr-2" style="color: #16a34a;"></i> Hasil Ranking</a>
                            <a class="dropdown-item py-2 font-weight-bold" href="<?= base_url('history') ?>"><i class="fas fa-history fa-fw mr-2" style="color: #16a34a;"></i> Riwayat Perhitungan</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('about') ?>" class="nav-link <?= ($segment == 'about') ? 'active' : '' ?>">
                            <i class="fas fa-info-circle mr-1"></i> Info Metode
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode(session('user_nama') ?? 'User') ?>&background=ffffff&color=15803d" alt="User" class="rounded-circle mr-2" width="30">
                            <span><?= esc(session('user_nama') ?? 'Admin') ?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right border-0 shadow-sm mt-2" aria-labelledby="userDropdown" style="border-radius: 8px;">
                            <a class="dropdown-item py-2" href="<?= base_url('profile') ?>"><i class="fas fa-user fa-sm fa-fw mr-2 text-muted"></i> Profil</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2 text-danger font-weight-bold" href="<?= base_url('logout') ?>" onclick="confirmLinkSwal(event, '<?= base_url('logout') ?>', 'Keluar dari aplikasi?')"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="content-area">
            <?php if(isset($title)): ?>
            <div class="d-flex justify-content-between align-items-center page-header">
                <h3 class="mb-0 font-weight-bold text-dark" style="color: #1e293b !important;">
                    <?= esc($title) ?>
                </h3>
            </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
    
    <footer class="mt-auto py-4 bg-white text-center border-top">
        <span class="text-muted font-weight-bold" style="font-size: 0.9rem;">
            Hak Cipta &copy; <?= date('Y') ?> SPK Pupuk (WP). Dibuat dengan <i class="fas fa-leaf text-success mx-1"></i>
        </span>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    function confirmSwal(e, id, text = 'Data tidak bisa dikembalikan.') {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin?',
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Lanjutkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if(result.isConfirmed) {
                document.getElementById('form-' + id).submit();
            }
        });
    }
    function confirmLinkSwal(e, url, text = 'Anda akan keluar dari aplikasi.') {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin?',
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Lanjutkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if(result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
    </script>
    
    <?= $this->renderSection('scripts') ?>
    
</body>
</html>