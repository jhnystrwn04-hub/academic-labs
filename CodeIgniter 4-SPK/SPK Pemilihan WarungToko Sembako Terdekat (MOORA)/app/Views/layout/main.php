<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SPK Pemilihan Warung/Toko Sembako Terdekat - Sistem Pendukung Keputusan menggunakan metode MOORA">
    <meta name="author" content="Kelompok SPK - Universitas">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏪</text></svg>">
    <title><?= esc($title ?? 'SPK Pemilihan Toko Sembako (MOORA)') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root { --warna-primer: #ea580c; /* Orange Sembako */ }
        body { background-color: #f8f9fa; display: flex; flex-direction: column; min-height: 100vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-custom { background-color: var(--warna-primer); }
        .navbar-custom .navbar-brand { color: #fff; font-weight: bold; }
        .navbar-custom .nav-link { color: rgba(255,255,255,0.9); font-weight: 500; padding: 0.5rem 1rem; }
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active { color: #fff; background-color: rgba(255,255,255,0.15); border-radius: 8px; }
        .navbar-custom .dropdown-menu { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-radius: 8px; }
        .navbar-custom .dropdown-item:hover, .navbar-custom .dropdown-item.active { background-color: rgba(234,88,12,0.1); color: var(--warna-primer); }
        .btn-primer { background-color: var(--warna-primer); color: white; border: none; }
        .btn-primer:hover { background-color: #c2410c; color: white; }
    </style>
</head>
<body>

    <?php $uriPath = service('uri')->getPath(); ?>

    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/dashboard') ?>">
                <i class="fa-solid fa-store me-2"></i> SPK Toko Sembako
            </a>
            <button class="navbar-toggler border-0 shadow-none text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fa-solid fa-bars text-white fs-4"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($uriPath, 'dashboard') !== false ? 'active' : '' ?>" href="<?= base_url('/dashboard') ?>">
                            <i class="fa-solid fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (strpos($uriPath, 'toko_sembako') !== false || strpos($uriPath, 'kriteria') !== false) ? 'active' : '' ?>" href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-database"></i> Master Data
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?= strpos($uriPath, 'toko_sembako') !== false ? 'active' : '' ?>" href="<?= base_url('/toko_sembako') ?>"><i class="fa-solid fa-store fa-fw me-2 text-muted"></i> Toko Sembako</a></li>
                            <li><a class="dropdown-item <?= strpos($uriPath, 'kriteria') !== false ? 'active' : '' ?>" href="<?= base_url('/kriteria') ?>"><i class="fa-solid fa-list-alt fa-fw me-2 text-muted"></i> Kriteria</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (strpos($uriPath, 'perhitungan') !== false || strpos($uriPath, 'ranking') !== false || strpos($uriPath, 'history') !== false) ? 'active' : '' ?>" href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-calculator"></i> Perhitungan MOORA
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?= strpos($uriPath, 'perhitungan') !== false ? 'active' : '' ?>" href="<?= base_url('/perhitungan') ?>"><i class="fa-solid fa-play fa-fw me-2 text-muted"></i> Jalankan Perhitungan</a></li>
                            <li><a class="dropdown-item <?= strpos($uriPath, 'ranking') !== false ? 'active' : '' ?>" href="<?= base_url('/ranking') ?>"><i class="fa-solid fa-trophy fa-fw me-2 text-muted"></i> Hasil Ranking</a></li>
                            <li><a class="dropdown-item <?= strpos($uriPath, 'history') !== false ? 'active' : '' ?>" href="<?= base_url('/history') ?>"><i class="fa-solid fa-history fa-fw me-2 text-muted"></i> Riwayat</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($uriPath, 'about') !== false ? 'active' : '' ?>" href="<?= base_url('/about') ?>">
                            <i class="fa-solid fa-info-circle"></i> Tentang
                        </a>
                    </li>
                    <?php if(session('user_role') === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($uriPath, 'user') !== false ? 'active' : '' ?>" href="<?= base_url('/user') ?>">
                            <i class="fa-solid fa-users"></i> Users
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-circle fs-5 me-1 align-middle"></i> 
                                <span class="align-middle fw-semibold"><?= esc(session('user_nama')) ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end mt-2">
                                <li><a class="dropdown-item" href="<?= base_url('/profile') ?>"><i class="fa-solid fa-user fa-fw me-2 text-muted"></i> Profil Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= base_url('/logout') ?>"><i class="fa-solid fa-sign-out-alt fa-fw me-2"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container flex-grow-1 my-4">
        <main>
            <?= $this->renderSection('content') ?>
            <?= $content ?? '' ?>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    <?php if (session()->getFlashdata('success')): ?>
    <script>
        Swal.fire({icon: 'success', title: 'Berhasil', text: '<?= session()->getFlashdata('success') ?>', timer: 2000, showConfirmButton: false});
    </script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <script>
        Swal.fire({icon: 'error', title: 'Gagal', text: '<?= session()->getFlashdata('error') ?>', timer: 3000, showConfirmButton: false});
    </script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('info')): ?>
    <script>
        Swal.fire({icon: 'info', title: 'Informasi', text: '<?= session()->getFlashdata('info') ?>', timer: 2000, showConfirmButton: false});
    </script>
    <?php endif; ?>

</body>
</html>
