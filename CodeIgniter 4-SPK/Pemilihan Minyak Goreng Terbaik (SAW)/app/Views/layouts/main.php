<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pemilihan Minyak Goreng Terbaik - SPK SAW">
    <meta name="author" content="Jhony">
    <title><?= $title ?? 'SPK Minyak Goreng Terbaik' ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏆</text></svg>">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
            color: #334155;
        }

        /* -------------------------
           Layout Wrapper & Sidebar
        -------------------------- */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            min-height: 100vh;
        }

        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: #ffffff;
            color: #334155;
            transition: all 0.3s;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.03);
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        #sidebar.active {
            margin-left: -260px;
        }

        .sidebar-header {
            padding: 22px 20px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
        }

        .sidebar-brand-icon {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-right: 12px;
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
        }

        .sidebar-brand-text {
            font-weight: 700;
            font-size: 1.15rem;
            color: #1e293b;
            letter-spacing: -0.3px;
        }

        /* -------------------------
           Sidebar Navigation
        -------------------------- */
        .nav-sidebar {
            padding: 15px;
            list-style: none;
            margin: 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-sidebar .nav-item {
            margin-bottom: 4px;
        }

        .nav-sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            color: #64748b;
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }

        .nav-sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.05rem;
            transition: color 0.2s ease;
        }

        .nav-header {
            padding: 20px 16px 8px 16px;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* CUSTOM CSS ACTIVE STATE REQUESTED */
        .nav-sidebar .nav-link.active {
            background-color: #4f46e5;
            color: #fff !important;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.25);
        }
        
        .nav-sidebar .nav-link:hover:not(.active) {
            background-color: rgba(79, 70, 229, 0.08);
            color: #4f46e5;
            border-radius: 8px;
        }

        /* -------------------------
           Content Area & Top Navbar
        -------------------------- */
        #content {
            width: 100%;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            background-color: #f8fafc;
        }

        .top-navbar {
            padding: 12px 24px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.01);
        }

        .btn-toggle {
            background: #f1f5f9;
            color: #475569;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-toggle:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .main-content {
            padding: 24px;
            flex: 1;
        }

        /* Footer */
        .main-footer {
            background: #ffffff;
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 0.85rem;
            display: flex;
            justify-content: space-between;
        }

        /* Scrollbar Styling for Sidebar */
        .nav-sidebar::-webkit-scrollbar { width: 5px; }
        .nav-sidebar::-webkit-scrollbar-track { background: transparent; }
        .nav-sidebar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .nav-sidebar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body>

    <?php
    // Logic Penentuan Active State Menggunakan Path URI
    $uri = service('uri');
    $path = $uri->getPath();

    // Fungsi helper untuk mengecek segment pertama/path aktif
    function isActive($path, $match) {
        if ($match === '/' || $match === 'dashboard') {
            return ($path === '/' || $path === '' || strpos($path, 'dashboard') === 0) ? 'active' : '';
        }
        return (strpos($path, $match) === 0) ? 'active' : '';
    }
    ?>

    <div class="wrapper">
        
        <nav id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-tint"></i>
                </div>
                <div class="sidebar-brand-text">
                    SPK Minyak Terbaik
                </div>
            </div>

            <ul class="nav-sidebar">
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= isActive($path, 'dashboard') ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>

                <li class="nav-header">── Master Data ──</li>
                <li class="nav-item">
                    <a href="<?= base_url('minyak-goreng') ?>" class="nav-link <?= isActive($path, 'minyak-goreng') ?>">
                        <i class="fas fa-tint"></i> Minyak Goreng
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('kriteria') ?>" class="nav-link <?= isActive($path, 'kriteria') ?>">
                        <i class="fas fa-list-alt"></i> Kriteria
                    </a>
                </li>

                <li class="nav-header">── Perhitungan SAW ──</li>
                <li class="nav-item">
                    <a href="<?= base_url('perhitungan') ?>" class="nav-link <?= isActive($path, 'perhitungan') ?>">
                        <i class="fas fa-calculator"></i> Jalankan Perhitungan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('ranking') ?>" class="nav-link <?= isActive($path, 'ranking') ?>">
                        <i class="fas fa-trophy"></i> Hasil Ranking
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('history') ?>" class="nav-link <?= isActive($path, 'history') ?>">
                        <i class="fas fa-history"></i> Riwayat
                    </a>
                </li>

                <li class="nav-header">── Informasi ──</li>
                <li class="nav-item">
                    <a href="<?= base_url('about') ?>" class="nav-link <?= isActive($path, 'about') ?>">
                        <i class="fas fa-info-circle"></i> Tentang Metode
                    </a>
                </li>

                <li class="nav-header">── Akun ──</li>
                <li class="nav-item">
                    <a href="<?= base_url('profile') ?>" class="nav-link <?= isActive($path, 'profile') ?>">
                        <i class="fas fa-user"></i> Profil
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('settings') ?>" class="nav-link <?= isActive($path, 'settings') ?>">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
                <li class="nav-item mt-3 border-top pt-3">
                    <a href="<?= base_url('logout') ?>" class="nav-link text-danger" onclick="return confirm('Apakah Anda yakin ingin keluar?');">
                        <i class="fas fa-sign-out-alt text-danger"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <div id="content">
            
            <nav class="navbar navbar-expand-lg top-navbar">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn-toggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="ml-auto d-flex align-items-center">
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userDropdown" data-toggle="dropdown">
                                <div class="bg-light d-flex align-items-center justify-content-center text-indigo font-weight-bold shadow-sm" style="width: 36px; height: 36px; border-radius: 50%; border: 2px solid #e2e8f0;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span class="ml-2 font-weight-bold text-dark d-none d-md-block">Administrator</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2" style="border-radius: 12px; min-width: 200px;">
                                <a class="dropdown-item py-2" href="<?= base_url('profile') ?>"><i class="fas fa-user fa-sm fa-fw mr-2 text-muted"></i> Profil Saya</a>
                                <a class="dropdown-item py-2" href="<?= base_url('settings') ?>"><i class="fas fa-cog fa-sm fa-fw mr-2 text-muted"></i> Pengaturan</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item py-2 text-danger font-weight-bold" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="main-content">
                <?= $this->renderSection('content') ?>
            </div>

            <footer class="main-footer">
                <div>
                    <strong>Copyright &copy; <?= date('Y') ?> SPK SAW Minyak Goreng.</strong> All rights reserved.
                </div>
                <div class="d-none d-sm-inline-block font-weight-bold">
                    CodeIgniter 4 <span class="text-indigo">v<?= \CodeIgniter\CodeIgniter::CI_VERSION ?></span>
                </div>
            </footer>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });

            // Prevent tooltip/dropdown issues inside content
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>