<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SPK Pemilihan Aplikasi Keuangan & Dompet Digital Terbaik - Sistem Pendukung Keputusan Metode Weighted Product (WP)">
    <meta name="author" content="Jhony">
    <title><?= esc($title ?? 'SPK Dompet Digital (WP)') ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏆</text></svg>">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        :root {
            --primary-color: #3b82f6; /* Soft Blue */
            --primary-light: #eff6ff;
            --primary-hover: #2563eb;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; 
            color: var(--text-dark);
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Navbar Styling */
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            padding: 0.75rem 0;
            z-index: 1030;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.25rem;
        }
        .navbar-brand .icon-box {
            width: 38px; height: 38px; 
            background: var(--primary-light); 
            color: var(--primary-color);
            border-radius: 10px; 
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        
        .nav-link-custom {
            color: var(--text-muted);
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-link-custom:hover {
            color: var(--primary-color);
            background-color: var(--primary-light);
        }
        .nav-item.active .nav-link-custom {
            color: var(--primary-color);
            background-color: var(--primary-light);
            font-weight: 600;
        }

        /* Layout Structure */
        .content-wrapper { 
            padding: 40px 15px; 
            flex-grow: 1; 
        }

        /* Helper Classes for theme */
        .text-indigo { color: var(--primary-color) !important; }
        .bg-indigo { background-color: var(--primary-color) !important; color: white; }
        .badge-indigo { background-color: var(--primary-light); color: var(--primary-color); }
        .btn-primary-custom { background-color: var(--primary-color); border-color: var(--primary-color); color: white; }
        .btn-primary-custom:hover { background-color: var(--primary-hover); border-color: var(--primary-hover); color: white; }

        /* Footer */
        .main-footer { 
            background: #ffffff; 
            padding: 24px 0; 
            text-align: center; 
            font-size: 0.875rem; 
            color: var(--text-muted); 
            border-top: 1px solid #e2e8f0;
            margin-top: auto;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: white;
                padding: 1rem;
                border-radius: 12px;
                box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
                position: absolute;
                top: 100%;
                left: 15px;
                right: 15px;
                z-index: 1040;
            }
        }
    </style>
</head>
<body>

<?php 
    // Deteksi menu aktif berdasarkan Segment URI CI4
    $uri = service('uri');
    $segment = $uri->getSegment(1); 
?>

<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <div class="icon-box">
                <i class="fas fa-wallet"></i>
            </div>
            <span>E-Wallet SPK</span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#mainNavbar" style="color: var(--text-dark);">
            <i class="fas fa-bars fa-lg"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto align-items-lg-center">
                <li class="nav-item <?= ($segment == '' || $segment == 'dashboard') ? 'active' : '' ?>">
                    <a class="nav-link nav-link-custom" href="<?= base_url('dashboard') ?>">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item dropdown <?= in_array($segment, ['ecommerce', 'kriteria']) ? 'active' : '' ?>">
                    <a class="nav-link nav-link-custom dropdown-toggle" href="#" data-toggle="dropdown">
                        <i class="fas fa-database"></i> Master Data
                    </a>
                    <div class="dropdown-menu border-0 shadow-sm" style="border-radius: 12px;">
                        <a class="dropdown-item py-2 <?= ($segment == 'ecommerce') ? 'text-primary font-weight-bold' : '' ?>" href="<?= base_url('ecommerce') ?>"><i class="fas fa-mobile-alt mr-2 text-muted"></i> Data Dompet Digital</a>
                        <a class="dropdown-item py-2 <?= ($segment == 'kriteria') ? 'text-primary font-weight-bold' : '' ?>" href="<?= base_url('kriteria') ?>"><i class="fas fa-list-check mr-2 text-muted"></i> Kriteria Penilaian</a>
                    </div>
                </li>

                <li class="nav-item dropdown <?= in_array($segment, ['perhitungan', 'ranking', 'history']) ? 'active' : '' ?>">
                    <a class="nav-link nav-link-custom dropdown-toggle" href="#" data-toggle="dropdown">
                        <i class="fas fa-calculator"></i> Analisis WP
                    </a>
                    <div class="dropdown-menu border-0 shadow-sm" style="border-radius: 12px;">
                        <a class="dropdown-item py-2 <?= ($segment == 'perhitungan') ? 'text-primary font-weight-bold' : '' ?>" href="<?= base_url('perhitungan') ?>"><i class="fas fa-play mr-2 text-muted"></i> Jalankan Perhitungan</a>
                        <a class="dropdown-item py-2 <?= ($segment == 'ranking') ? 'text-primary font-weight-bold' : '' ?>" href="<?= base_url('ranking') ?>"><i class="fas fa-trophy mr-2 text-warning"></i> Hasil Ranking</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item py-2 <?= ($segment == 'history') ? 'text-primary font-weight-bold' : '' ?>" href="<?= base_url('history') ?>"><i class="fas fa-history mr-2 text-muted"></i> Riwayat Analisis</a>
                    </div>
                </li>

                <li class="nav-item <?= ($segment == 'about') ? 'active' : '' ?>">
                    <a class="nav-link nav-link-custom" href="<?= base_url('about') ?>">
                        <i class="fas fa-info-circle"></i> Tentang
                    </a>
                </li>
                
                <?php if(session('user_role') === 'admin'): ?>
                <li class="nav-item <?= ($segment == 'user') ? 'active' : '' ?>">
                    <a class="nav-link nav-link-custom" href="<?= base_url('user') ?>">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-toggle="dropdown" style="gap: 10px;">
                        <div class="text-right d-none d-lg-block">
                            <div class="font-weight-bold" style="font-size: 0.9rem; color: var(--text-dark);"><?= esc(session('user_nama') ?? 'User') ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);"><?= esc(ucfirst(session('user_role') ?? 'Guest')) ?></div>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode(session('user_nama') ?? 'User') ?>&background=eff6ff&color=3b82f6&bold=true" class="rounded-circle" width="40" height="40" alt="Avatar">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" style="border-radius: 12px; margin-top: 10px;">
                        <a class="dropdown-item py-2" href="<?= base_url('profile') ?>"><i class="fas fa-user-circle text-muted mr-2"></i> Profil Saya</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item py-2 text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt mr-2"></i> Keluar</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="content-wrapper container">
    <?= $this->renderSection('content') ?>
</main>

<!-- FOOTER -->
<footer class="main-footer">
    <div class="container">
        <strong>&copy; <?= date('Y') ?> SPK Pemilihan Dompet Digital Terbaik.</strong> 
        Metode <span class="text-indigo font-weight-bold">Weighted Product (WP)</span>.
    </div>
</footer>
        
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// === GLOBAL: Ganti semua form confirm() native dengan SweetAlert2 ===
document.addEventListener('DOMContentLoaded', function () {
    // Intercept semua form dengan data-confirm="swal"
    document.querySelectorAll('form[data-confirm-swal]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var title   = form.getAttribute('data-title') || 'Konfirmasi Tindakan';
            var text    = form.getAttribute('data-text') || 'Apakah Anda yakin?';
            var confirm = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan!';
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#64748b',
                confirmButtonText: confirm,
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'rounded-pill px-4',
                    cancelButton: 'rounded-pill px-4'
                }
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.removeEventListener('submit', arguments.callee);
                    form.submit();
                }
            });
        });
    });

    // Flash message via Swal jika ada di session
    <?php if(session()->getFlashdata('success')): ?>
    Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= addslashes(session()->getFlashdata('success')) ?>', timer: 2500, showConfirmButton: false });
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
    Swal.fire({ icon: 'error', title: 'Gagal!', text: '<?= addslashes(session()->getFlashdata('error')) ?>', timer: 3000, showConfirmButton: true });
    <?php endif; ?>
});
</script>

</body>
</html>

