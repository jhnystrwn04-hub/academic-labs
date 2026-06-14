<?php
// Mendapatkan instance URI untuk mendeteksi halaman aktif
$uri = service('uri');
$segment1 = $uri->getTotalSegments() > 0 ? $uri->getSegment(1) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SPK Pemilihan Merek Beras Terbaik - SPK SAW">
    <meta name="author" content="Arian">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏆</text></svg>">
    <title><?= $title ?? 'SPK Beras (SAW)' ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background-color: #f8fafc; /* Slate 50 */
            font-family: 'Inter', sans-serif;
            color: #334155;
            overflow-x: hidden;
        }

        /* -----------------------
           SIDEBAR STYLING
           ----------------------- */
        .main-sidebar {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background-color: #ffffff;
            box-shadow: 4px 0 15px rgba(0,0,0,0.03);
            z-index: 1038;
            display: flex;
            flex-direction: column;
        }

        .brand-link {
            display: flex;
            align-items: center;
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-weight: 800;
            font-size: 1.3rem;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .brand-link:hover {
            color: #d97706;
            text-decoration: none;
        }

        .brand-icon {
            background: linear-gradient(135deg, #d97706, #fcd34d);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 14px;
            box-shadow: 0 4px 6px rgba(217,119,6,0.2);
        }

        .sidebar-menu-wrapper {
            padding: 1rem 0.8rem;
            overflow-y: auto;
            flex: 1;
        }

        /* Hilangkan scrollbar bawaan untuk estetika */
        .sidebar-menu-wrapper::-webkit-scrollbar { width: 5px; }
        .sidebar-menu-wrapper::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        .nav-sidebar {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-header {
            padding: 1.5rem 1rem 0.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .nav-sidebar .nav-item { margin-bottom: 2px; }
        
        .nav-sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 0.7rem 1rem;
            color: #64748b;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .nav-sidebar .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            text-align: center;
            margin-right: 12px;
            transition: color 0.2s ease;
        }

        /* --- ATURAN CSS KUSTOM SESUAI TUGAS --- */
        .nav-sidebar .nav-link.active { 
            background-color: #d97706; 
            color: #fff !important; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(217,119,6,0.3);
        }
        
        .nav-sidebar .nav-link.active i {
            color: #ffffff;
        }

        .nav-sidebar .nav-link:hover:not(.active) { 
            background-color: rgba(217,119,6,0.08); 
            color: #d97706; 
            border-radius: 8px; 
        }

        .nav-sidebar .nav-link:hover:not(.active) i {
            color: #d97706;
        }

        /* -----------------------
           MAIN CONTENT WRAPPER
           ----------------------- */
        .content-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .main-header {
            height: 70px;
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            border-bottom: 1px solid #f1f5f9;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .content {
            padding: 2rem;
            flex: 1;
        }

        .main-footer {
            background: #ffffff;
            padding: 1.5rem 2rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.85rem;
            color: #94a3b8;
            text-align: center;
        }

        /* Utilities */
        .text-indigo { color: #d97706 !important; }
        .hover-indigo:hover { color: #b45309 !important; }
        
    </style>
    <!-- Render block untuk style spesifik halaman -->
    <?= $this->renderSection('styles') ?>
</head>
<body>

    <aside class="main-sidebar">
        <a href="<?= base_url('dashboard') ?>" class="brand-link">
            <div class="brand-icon">
                <i class="fas fa-seedling"></i>
            </div>
            SPK Beras <span class="text-indigo ml-1" style="font-size:0.7em;">SAW</span>
        </a>

        <div class="sidebar-menu-wrapper">
            <ul class="nav-sidebar">
                
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($segment1 == '' || $segment1 == 'dashboard') ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-header">Master Data</li>
                
                <li class="nav-item">
                    <a href="<?= base_url('beras') ?>" class="nav-link <?= ($segment1 == 'beras') ? 'active' : '' ?>">
                        <i class="fas fa-box-open"></i>
                        <span>Data Beras</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?= base_url('kriteria') ?>" class="nav-link <?= ($segment1 == 'kriteria') ? 'active' : '' ?>">
                        <i class="fas fa-list-alt"></i>
                        <span>Data Kriteria</span>
                    </a>
                </li>

                <li class="nav-header">Perhitungan SAW</li>
                
                <li class="nav-item">
                    <a href="<?= base_url('perhitungan') ?>" class="nav-link <?= ($segment1 == 'perhitungan') ? 'active' : '' ?>">
                        <i class="fas fa-calculator"></i>
                        <span>Jalankan Perhitungan</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?= base_url('ranking') ?>" class="nav-link <?= ($segment1 == 'ranking') ? 'active' : '' ?>">
                        <i class="fas fa-trophy"></i>
                        <span>Hasil Ranking</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?= base_url('history') ?>" class="nav-link <?= ($segment1 == 'history') ? 'active' : '' ?>">
                        <i class="fas fa-history"></i>
                        <span>Riwayat</span>
                    </a>
                </li>

                <li class="nav-header">Informasi</li>
                
                <li class="nav-item">
                    <a href="<?= base_url('about') ?>" class="nav-link <?= ($segment1 == 'about') ? 'active' : '' ?>">
                        <i class="fas fa-info-circle"></i>
                        <span>Tentang Metode</span>
                    </a>
                </li>

                <li class="nav-header">Akun</li>
                
                <li class="nav-item">
                    <a href="<?= base_url('profile') ?>" class="nav-link <?= ($segment1 == 'profile') ? 'active' : '' ?>">
                        <i class="fas fa-user"></i>
                        <span>Profil</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?= base_url('settings') ?>" class="nav-link <?= ($segment1 == 'settings') ? 'active' : '' ?>">
                        <i class="fas fa-cog"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <a href="<?= base_url('logout') ?>" class="nav-link text-danger hover-indigo" style="background-color: #fff1f2;">
                        <i class="fas fa-sign-out-alt text-danger"></i>
                        <span>Logout</span>
                    </a>
                </li>

            </ul>
        </div>
    </aside>

    <div class="content-wrapper">
        
        <header class="main-header">
            <div class="d-flex align-items-center">
                <h5 class="mb-0 font-weight-bold text-dark d-none d-md-block"><?= esc($title ?? 'Beranda') ?></h5>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark" data-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode(session('user_nama') ?? 'Admin') ?>&background=d97706&color=fff&rounded=true" alt="User Avatar" class="rounded-circle mr-2" width="35" height="35">
                        <div class="d-none d-md-block text-right">
                            <span class="d-block font-weight-bold" style="font-size: 0.9rem; line-height: 1.2;"><?= esc(session('user_nama') ?? 'Administrator') ?></span>
                            <span class="text-muted" style="font-size: 0.75rem;"><?= esc(session('user_email') ?? 'admin@spkberas.com') ?></span>
                        </div>
                        <i class="fas fa-chevron-down ml-2 text-muted" style="font-size: 0.8rem;"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" style="border-radius: 8px;">
                        <a href="<?= base_url('profile') ?>" class="dropdown-item py-2"><i class="fas fa-user fa-fw mr-2 text-muted"></i> Profil Saya</a>
                        <a href="<?= base_url('settings') ?>" class="dropdown-item py-2"><i class="fas fa-cog fa-fw mr-2 text-muted"></i> Pengaturan</a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('logout') ?>" class="dropdown-item py-2 text-danger"><i class="fas fa-sign-out-alt fa-fw mr-2"></i> Logout</a>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="main-footer">
            <strong>Copyright &copy; <?= date('Y') ?> SPK Pemilihan Beras Terbaik.</strong> 
            Dirancang dengan metode Simple Additive Weighting.
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>