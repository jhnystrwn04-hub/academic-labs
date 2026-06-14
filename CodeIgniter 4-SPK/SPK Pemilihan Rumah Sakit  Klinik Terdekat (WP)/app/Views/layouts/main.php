<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SPK Pemilihan Rumah Sakit & Klinik - Metode WP">
    <meta name="author" content="Administrator">
    <title><?= $title ?? 'SPK Faskes WP' ?> | SPK Faskes WP</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏆</text></svg>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root { --warna-primer: #0ba360; }
        .text-primer { color: var(--warna-primer) !important; }
        .bg-primer { background-color: var(--warna-primer) !important; color: white !important; }
        .badge-primer { background-color: var(--warna-primer); color: white; }
        .btn-primer { background-color: var(--warna-primer); color: white; border: none; }
        .btn-primer:hover { background-color: #09874f; color: white; }
        .btn-outline-primer { border: 1px solid var(--warna-primer); color: var(--warna-primer); }
        .btn-outline-primer:hover { background-color: var(--warna-primer); color: white; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            overflow-x: hidden;
        }

        /* Navbar Styling */
        .main-header {
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-bottom: 1px solid #e2e8f0;
            z-index: 1030;
        }

        /* Sidebar Styling */
        .main-sidebar {
            background-color: #ffffff;
            width: 260px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            box-shadow: 2px 0 10px rgba(0,0,0,0.02);
            border-right: 1px solid #e2e8f0;
            overflow-y: auto;
            transition: all 0.3s ease-in-out;
        }

        .brand-link {
            display: flex;
            align-items: center;
            padding: 1.25rem 1.5rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b !important;
            text-decoration: none;
            border-bottom: 1px solid #e2e8f0;
        }

        .brand-link i {
            color: #0ba360;
            font-size: 1.5rem;
            margin-right: 12px;
        }

        /* Sidebar Menu Custom CSS */
        .nav-sidebar {
            padding: 1rem 0.8rem;
            list-style: none;
            margin: 0;
        }

        .nav-sidebar .nav-header {
            padding: 1.5rem 1rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-sidebar .nav-item {
            margin-bottom: 4px;
        }

        .nav-sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 0.6rem 1rem;
            color: #64748b;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-sidebar .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 10px;
            text-align: center;
        }

        .nav-sidebar .nav-link.active {
            background-color: #0ba360;
            color: #ffffff !important;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(11, 163, 96, 0.2);
        }

        .nav-sidebar .nav-link:hover:not(.active) {
            background-color: rgba(11, 163, 96, 0.08);
            color: #0ba360;
            border-radius: 8px;
        }

        /* Main Content Wrapper */
        .content-wrapper {
            margin-left: 260px;
            padding: 20px 30px;
            min-height: 100vh;
            padding-top: 80px;
            transition: all 0.3s ease-in-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-sidebar { transform: translateX(-260px); }
            .content-wrapper { margin-left: 0; padding: 15px; padding-top: 80px; }
            .sidebar-open .main-sidebar { transform: translateX(0); }
        }
    </style>
</head>
<body>

    <?php 
        $currentUrl = uri_string();
        function isActive($path, $currentUrl) {
            if ($path === '/' || $path === '') {
                return ($currentUrl === '' || $currentUrl === '/') ? 'active' : '';
            }
            return (strpos($currentUrl, $path) === 0) ? 'active' : '';
        }
    ?>

    <nav class="navbar navbar-expand navbar-light main-header fixed-top" style="margin-left: 260px;">
        <ul class="navbar-nav">
            <li class="nav-item d-md-none">
                <a class="nav-link text-dark" id="sidebarToggle" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle font-weight-bold text-dark" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode(session('user_nama') ?? 'Admin') ?>&background=0ba360&color=fff" class="rounded-circle mr-2" width="30" height="30" alt="User">
                    <?= esc(session('user_nama') ?? 'Administrator') ?>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" style="border-radius: 8px;" aria-labelledby="userDropdown">
                    <a class="dropdown-item py-2 text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt mr-2"></i> Keluar</a>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar">
        <a href="<?= base_url('/dashboard') ?>" class="brand-link">
            <i class="fa-solid fa-staff-snake"></i>
            <span>SPK Faskes WP</span>
        </a>

        <div class="sidebar">
            <ul class="nav-sidebar">
                <li class="nav-item">
                    <a href="<?= base_url('/dashboard') ?>" class="nav-link <?= isActive('dashboard', $currentUrl) ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-header">Master Data</li>
                <li class="nav-item">
                    <a href="<?= base_url('faskes') ?>" class="nav-link <?= isActive('faskes', $currentUrl) ?>">
                        <i class="fas fa-hospital"></i>
                        <span>Fasilitas Kesehatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('kriteria') ?>" class="nav-link <?= isActive('kriteria', $currentUrl) ?>">
                        <i class="fas fa-list-alt"></i>
                        <span>Kriteria Penilaian</span>
                    </a>
                </li>

                <li class="nav-header">Perhitungan WP</li>
                <li class="nav-item">
                    <a href="<?= base_url('perhitungan') ?>" class="nav-link <?= ($currentUrl == 'perhitungan' || strpos($currentUrl, 'perhitungan/hasil') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-calculator"></i>
                        <span>Jalankan Perhitungan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('ranking') ?>" class="nav-link <?= isActive('ranking', $currentUrl) ?>">
                        <i class="fas fa-trophy"></i>
                        <span>Hasil Ranking</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('history') ?>" class="nav-link <?= isActive('history', $currentUrl) ?>">
                        <i class="fas fa-history"></i>
                        <span>Riwayat Kalkulasi</span>
                    </a>
                </li>

                <li class="nav-header">Informasi</li>
                <li class="nav-item">
                    <a href="<?= base_url('about') ?>" class="nav-link <?= isActive('about', $currentUrl) ?>">
                        <i class="fas fa-info-circle"></i>
                        <span>Tentang Metode WP</span>
                    </a>
                </li>

                <?php if(session('user_role') === 'admin'): ?>
                <li class="nav-header">Sistem</li>
                <li class="nav-item">
                    <a href="<?= base_url('user') ?>" class="nav-link <?= isActive('user', $currentUrl) ?>">
                        <i class="fas fa-users-cog"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item mt-3 border-top pt-2">
                    <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <div class="content-wrapper">
        <?= $this->renderSection('content') ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sidebar-open');
        });

        function adjustNavbar() {
            if (window.innerWidth <= 768) {
                document.querySelector('.main-header').style.marginLeft = '0';
            } else {
                document.querySelector('.main-header').style.marginLeft = '260px';
            }
        }
        window.addEventListener('resize', adjustNavbar);
        adjustNavbar();
    </script>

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-confirm').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const text = this.getAttribute('data-text') || "Data yang dihapus tidak dapat dikembalikan!";
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#0ba360',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Lanjutkan!',
                        cancelButtonText: 'Batal',
                        customClass: {
                            confirmButton: 'shadow-sm',
                            cancelButton: 'shadow-sm'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>