<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Ratu Aksesoris | SCM Premium' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; position: relative; }
        
        /* ========== SIDEBAR PREMIUM ========== */
        #sidebar-wrapper { width: 280px; background: linear-gradient(180deg, #0b1120 0%, #111827 100%); color: #e2e8f0; transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); position: fixed; height: 100vh; z-index: 1000; box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15); overflow-y: auto; }
        #sidebar-wrapper::-webkit-scrollbar { width: 5px; }
        #sidebar-wrapper::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        
        #sidebar-wrapper.collapsed { width: 85px; }
        #sidebar-wrapper.collapsed .sidebar-header .logo-text, 
        #sidebar-wrapper.collapsed .menu-item span, 
        #sidebar-wrapper.collapsed .dropdown-toggle span, 
        #sidebar-wrapper.collapsed .submenu span, 
        #sidebar-wrapper.collapsed .dropdown-toggle .arrow,
        #sidebar-wrapper.collapsed .user-card-info { display: none; }
        
        #sidebar-wrapper.collapsed .sidebar-header { justify-content: center; padding: 1.5rem 0; }
        #sidebar-wrapper.collapsed .btn-minimize i { transform: rotate(180deg); }
        #sidebar-wrapper.collapsed .user-card { padding: 1rem 0; justify-content: center; margin: 0.5rem; }
        #sidebar-wrapper.collapsed .user-card-img { width: 45px; height: 45px; margin-right: 0; }
        
        .sidebar-header { display: flex; align-items: center; justify-content: space-between; padding: 1.8rem 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .logo-area { display: flex; align-items: center; gap: 0.8rem; }
        .logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #fbbf24, #fef3c7); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.3rem; color: #111827; box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
        .logo-text { font-weight: 700; font-size: 1.25rem; letter-spacing: -0.3px; color: #ffffff; }
        .logo-text small { font-size: 0.7rem; display: block; font-weight: 400; color: #9ca3af; letter-spacing: 0.5px; text-transform: uppercase; }
        
        .btn-minimize { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #9ca3af; width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; cursor: pointer; }
        .btn-minimize:hover { background: rgba(255,255,255,0.15); color: #ffffff; }

        /* USER CARD SIDEBAR */
        .user-card { display: flex; align-items: center; padding: 1.2rem; background: rgba(255, 255, 255, 0.03); margin: 1rem; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.05); transition: 0.3s; }
        .user-card-img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; margin-right: 12px; border: 2px solid #fbbf24; box-shadow: 0 0 10px rgba(251, 191, 36, 0.2); }
        .user-card-info { overflow: hidden; }
        .user-card-name { display: block; font-weight: 600; font-size: 0.95rem; color: #fff; white-space: nowrap; text-overflow: ellipsis; }
        .user-card-role { display: block; font-size: 0.75rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .sidebar-menu { padding: 0 1rem; }
        .menu-item, .dropdown-toggle { display: flex; align-items: center; gap: 1rem; padding: 0.85rem 1.2rem; margin: 0.3rem 0; border-radius: 12px; color: #9ca3af; text-decoration: none; font-weight: 500; transition: all 0.3s ease; cursor: pointer; }
        .menu-item i, .dropdown-toggle i { width: 24px; font-size: 1.25rem; text-align: center; }
        .menu-item:hover, .dropdown-toggle:hover { background: rgba(255,255,255,0.08); color: #ffffff; transform: translateX(5px); }
        .menu-item.active { background: linear-gradient(95deg, #2563eb, #1d4ed8); color: #ffffff; box-shadow: 0 4px 15px rgba(37,99,235,0.3); }
        
        .dropdown-toggle { justify-content: space-between; }
        .dropdown-toggle .arrow { font-size: 0.8rem; transition: transform 0.3s ease; }
        .dropdown-group.open .dropdown-toggle .arrow { transform: rotate(180deg); }
        .submenu { padding-left: 1.5rem; display: none; margin-left: 1.8rem; border-left: 1px solid rgba(255,255,255,0.1); }
        .dropdown-group.open .submenu { display: block; }
        .divider-side { height: 1px; background: rgba(255,255,255,0.08); margin: 1.2rem 0; }
        
        /* ========== CONTENT AREA ========== */
        #page-content-wrapper { margin-left: 280px; width: calc(100% - 280px); transition: all 0.4s; min-height: 100vh; }
        #sidebar-wrapper.collapsed + #page-content-wrapper { margin-left: 85px; width: calc(100% - 85px); }
        
        .navbar-premium { background: #ffffff; padding: 1rem 2rem; border-radius: 0 0 20px 20px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); margin-bottom: 2rem; border-bottom: 1px solid #f3f4f6; }
        .page-title-section h1 { font-size: 1.5rem; font-weight: 700; margin: 0; color: #111827; }
        .digital-clock { font-family: 'Inter', monospace; background: #f8fafc; padding: 6px 14px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; color: #475569; border: 1px solid #e2e8f0; }
        
        .user-info-card { display: flex; align-items: center; gap: 1rem; background: #f8fafc; padding: 6px 14px; border-radius: 50px; border: 1px solid #e2e8f0; }
        .nav-profile-img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid #2563eb; cursor: pointer; transition: 0.3s; }
        .nav-profile-img:hover { transform: scale(1.1); }
        .btn-icon-circle { background: #f1f5f9; border: 1px solid #e2e8f0; width: 40px; height: 40px; border-radius: 50%; color: #64748b; transition: 0.3s; }
        .btn-icon-circle:hover { background: #fee2e2; color: #dc2626; }
        .content-wrapper { padding: 0 2rem 2.5rem 2rem; }
    </style>
</head>
<body>
<div id="wrapper">
    <?php 
        $role = session()->get('role');
        $nama = session()->get('nama');
        $foto = session()->get('foto_profile') ?: 'default.png';
    ?>
    
    <div id="sidebar-wrapper">
        <div class="sidebar-header">
            <div class="logo-area">
                <div class="logo-icon">RA</div>
                <div class="logo-text">Ratu Aksesoris<small>SCM Premium</small></div>
            </div>
            <button class="btn-minimize" id="minimizeSidebarBtn"><i class="fas fa-bars"></i></button>
        </div>

        <div class="user-card shadow-sm">
            <img src="<?= base_url('uploads/profiles/' . $foto) ?>" class="user-card-img" alt="Profile" onerror="this.src='<?= base_url('uploads/profiles/default.png') ?>'">
            <div class="user-card-info">
                <span class="user-card-name"><?= $nama ?></span>
                <span class="user-card-role"><?= strtoupper($role) ?></span>
            </div>
        </div>

        <div class="sidebar-menu mt-2">
            <a href="<?= base_url('dashboard') ?>" class="menu-item">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>

            <?php if ($role == 'admin' || $role == 'staff_gudang') : ?>
            <div class="dropdown-group">
                <div class="dropdown-toggle">
                    <i class="fas fa-database"></i> <span>Master Data</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="submenu">
                    <a href="<?= base_url('products') ?>" class="menu-item"><i class="fas fa-box"></i> <span>Produk</span></a>
                    <?php if ($role == 'admin') : ?>
                        <a href="<?= base_url('categories') ?>" class="menu-item"><i class="fas fa-tags"></i> <span>Kategori</span></a>
                    <?php endif; ?>
                    <a href="<?= base_url('suppliers') ?>" class="menu-item"><i class="fas fa-truck-loading"></i> <span>Supplier</span></a>
                    <?php if ($role == 'admin') : ?>
                        <a href="<?= base_url('customers') ?>" class="menu-item"><i class="fas fa-users"></i> <span>Customer</span></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($role == 'admin' || $role == 'staff_gudang') : ?>
            <div class="dropdown-group">
                <div class="dropdown-toggle">
                    <i class="fas fa-exchange-alt"></i> <span>Transaksi</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="submenu">
                    <a href="<?= base_url('purchases') ?>" class="menu-item"><i class="fas fa-shopping-cart"></i> <span>Pembelian (PO)</span></a>
                    <?php if ($role == 'admin') : ?>
                        <a href="<?= base_url('sales') ?>" class="menu-item"><i class="fas fa-cash-register"></i> <span>Penjualan</span></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($role == 'admin' || $role == 'staff_gudang') : ?>
            <div class="dropdown-group">
                <div class="dropdown-toggle">
                    <i class="fas fa-boxes"></i> <span>Inventory</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="submenu">
                    <a href="<?= base_url('stocks') ?>" class="menu-item"><i class="fas fa-clipboard-list"></i> <span>Manajemen Stok</span></a>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($role == 'admin' || $role == 'owner') : ?>
            <div class="dropdown-group">
                <div class="dropdown-toggle">
                    <i class="fas fa-chart-pie"></i> <span>Laporan</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="submenu">
                    <a href="<?= base_url('reports/stock-alert') ?>" class="menu-item"><i class="fas fa-exclamation-triangle"></i> <span>Stok Rendah</span></a>
                    <a href="<?= base_url('reports/top-products') ?>" class="menu-item"><i class="fas fa-medal"></i> <span>Produk Terlaris</span></a>
                    <a href="<?= base_url('reports/revenue') ?>" class="menu-item"><i class="fas fa-wallet"></i> <span>Keuangan</span></a>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($role == 'admin') : ?>
            <div class="divider-side"></div>
            <div class="dropdown-group">
                <div class="dropdown-toggle">
                    <i class="fas fa-cogs"></i> <span>Pengaturan</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="submenu">
                    <a href="<?= base_url('users') ?>" class="menu-item"><i class="fas fa-users-cog"></i> <span>Manajemen User</span></a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="page-content-wrapper">
        <div class="navbar-premium">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div class="page-title-section">
                    <h1 id="pageTitle"><?= $title ?? 'Dashboard' ?></h1>
                    <div class="digital-clock" id="liveClock">
                        <i class="far fa-calendar-alt text-primary"></i> <span id="clockTime">--/--/----</span>
                    </div>
                </div>
                
                <div class="d-flex align-items-center gap-3 mt-2 mt-sm-0">
                    <div class="user-info-card shadow-sm">
                        <span class="user-name text-dark"><strong><?= $nama ?></strong> <span class="badge bg-light text-secondary border"><?= strtoupper($role) ?></span></span>
                        <div class="dropdown">
                            <img src="<?= base_url('uploads/profiles/' . $foto) ?>" 
                                 class="nav-profile-img shadow-sm" 
                                 id="dropdownMenuButton" 
                                 data-bs-toggle="dropdown" 
                                 aria-expanded="false" 
                                 onerror="this.src='<?= base_url('uploads/profiles/default.png') ?>'">
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item py-2 fw-medium text-secondary" href="<?= base_url('profile') ?>"><i class="fas fa-user-shield me-2 text-primary"></i> Profile Setting</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 fw-medium text-danger" href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                    <button class="btn-icon-circle shadow-sm" id="logoutPowerBtn" title="Logout"><i class="fas fa-power-off"></i></button>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar-wrapper');
    const minimizeBtn = document.getElementById('minimizeSidebarBtn');

    minimizeBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
    });

    const dropdownGroups = document.querySelectorAll('.dropdown-group');
    dropdownGroups.forEach(group => {
        const toggleBtn = group.querySelector('.dropdown-toggle');
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (sidebar.classList.contains('collapsed')) return;
            group.classList.toggle('open');
        });
    });

    function updateClock() {
        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        document.getElementById('clockTime').innerHTML = `${days[now.getDay()]}, ${now.getDate().toString().padStart(2, '0')}/${(now.getMonth()+1).toString().padStart(2, '0')}/${now.getFullYear()}  •  ${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2,'0')}`;
    }
    updateClock();
    setInterval(updateClock, 1000);

    document.getElementById('logoutPowerBtn').addEventListener('click', () => {
        if (confirm('Yakin ingin keluar dari sistem?')) window.location.href = "<?= base_url('auth/logout') ?>";
    });
</script>
</body>
</html>