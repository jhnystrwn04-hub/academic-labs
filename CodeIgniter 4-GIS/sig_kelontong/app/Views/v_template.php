<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>GIS Toko Kelontong — <?= isset($judul) ? $judul : 'Dashboard' ?></title>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/fontawesome/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/css/components.css') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ===================================================
       ROOT VARIABLES — GREEN GEO THEME
    =================================================== */
    :root {
      --primary:        #1a9e5c;
      --primary-dark:   #147a46;
      --primary-darker: #0e5c34;
      --primary-light:  #d1fae5;
      --accent:         #0d9488;
      --gradient:       linear-gradient(135deg, #1a9e5c 0%, #0d9488 100%);
      --gradient-dark:  linear-gradient(180deg, #0f2a1a 0%, #1a3d28 60%, #0f2a1a 100%);
      --sidebar-w:      252px;
      --sidebar-gap:    14px;
      --sidebar-text:   rgba(255,255,255,0.55);
      --sidebar-hover:  rgba(255,255,255,0.08);
      --sidebar-active: rgba(255,255,255,0.12);
      --radius:         16px;
      --shadow-sm:      0 2px 12px rgba(0,0,0,0.06);
      --shadow-md:      0 8px 32px rgba(0,0,0,0.10);
      --shadow-lg:      0 20px 60px rgba(0,0,0,0.18);
    }

    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

    body { background: #f0f4f2 !important; }

    /* ===================================================
       FLOATING SIDEBAR
    =================================================== */
    .main-sidebar {
      position: fixed !important;
      left: var(--sidebar-gap) !important;
      top: var(--sidebar-gap) !important;
      bottom: var(--sidebar-gap) !important;
      width: var(--sidebar-w) !important;
      border-radius: 20px !important;
      overflow: hidden !important;
      background: var(--gradient-dark) !important;
      box-shadow: var(--shadow-lg), 0 0 0 1px rgba(255,255,255,0.04) !important;
      z-index: 990 !important;
      transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                  width 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
      display: flex !important;
      flex-direction: column !important;
    }

    #sidebar-wrapper {
      display: flex;
      flex-direction: column;
      height: 100%;
      overflow-y: auto;
      overflow-x: hidden;
      scrollbar-width: thin;
      scrollbar-color: rgba(255,255,255,0.1) transparent;
    }

    #sidebar-wrapper::-webkit-scrollbar { width: 3px; }
    #sidebar-wrapper::-webkit-scrollbar-track { background: transparent; }
    #sidebar-wrapper::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }

    /* Sidebar Brand */
    .sidebar-brand {
      background: transparent !important;
      padding: 22px 20px 18px !important;
      border-bottom: 1px solid rgba(255,255,255,0.07) !important;
      flex-shrink: 0;
    }

    .sidebar-brand a {
      color: #fff !important;
      font-size: 16px !important;
      font-weight: 800 !important;
      letter-spacing: -0.3px;
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none !important;
    }

    .sidebar-brand-icon {
      width: 34px; height: 34px;
      background: var(--gradient);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 16px; color: #fff; flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(26,158,92,0.4);
    }

    /* Section headers in sidebar */
    .sidebar-menu > li.menu-header {
      color: rgba(255,255,255,0.25) !important;
      font-size: 9.5px !important;
      font-weight: 700 !important;
      letter-spacing: 1.4px !important;
      text-transform: uppercase !important;
      padding: 18px 20px 6px !important;
    }

    /* Flat nav links */
    .sidebar-menu li > a.nav-link,
    .sidebar-menu li > a,
    .sidebar-flat-link {
      display: flex !important;
      align-items: center !important;
      padding: 9px 14px !important;
      margin: 2px 10px !important;
      border-radius: 10px !important;
      color: var(--sidebar-text) !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      text-decoration: none !important;
      gap: 10px;
      transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease !important;
      cursor: pointer;
    }

    .sidebar-menu li > a.nav-link:hover,
    .sidebar-menu li > a:hover,
    .sidebar-flat-link:hover {
      background: var(--sidebar-hover) !important;
      color: rgba(255,255,255,0.9) !important;
      transform: translateX(3px) !important;
      text-decoration: none !important;
    }

    /* Icon wrapper in sidebar */
    .sidebar-menu li > a i,
    .sidebar-flat-link i {
      width: 20px !important;
      height: 20px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 13px !important;
      border-radius: 6px !important;
      background: rgba(255,255,255,0.07) !important;
      flex-shrink: 0 !important;
      transition: background 0.18s !important;
    }

    .sidebar-flat-link.active,
    .sidebar-menu li.active > a,
    .sidebar-menu li > a.active {
      background: var(--gradient) !important;
      color: #fff !important;
      box-shadow: 0 4px 16px rgba(26,158,92,0.35) !important;
      transform: none !important;
    }

    .sidebar-flat-link.active i,
    .sidebar-menu li.active > a i {
      background: rgba(255,255,255,0.2) !important;
    }

    /* Sub-menu dropdown */
    .sidebar-menu ul.dropdown-menu {
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
      padding: 0 !important;
    }

    .sidebar-menu ul.dropdown-menu li a {
      padding: 7px 14px 7px 44px !important;
      font-size: 12.5px !important;
    }

    /* Sidebar footer (user) */
    .sidebar-footer {
      margin-top: auto;
      padding: 14px 12px;
      border-top: 1px solid rgba(255,255,255,0.07);
      flex-shrink: 0;
    }

    .sidebar-footer-inner {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 10px;
      border-radius: 10px;
      background: rgba(255,255,255,0.05);
      cursor: pointer;
      transition: background 0.18s;
    }

    .sidebar-footer-inner:hover { background: rgba(255,255,255,0.09); }

    .sidebar-footer-avatar {
      width: 32px; height: 32px; border-radius: 9px;
      background: var(--gradient);
      display: flex; align-items: center; justify-content: center;
      font-size: 13px; color: #fff; flex-shrink: 0;
    }

    .sidebar-footer-info { flex: 1; min-width: 0; }
    .sidebar-footer-name { font-size: 12px; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sidebar-footer-role { font-size: 10px; color: rgba(255,255,255,0.4); }

    /* ===================================================
       CONTENT OFFSET
    =================================================== */
    .main-content {
      padding-left: calc(var(--sidebar-w) + var(--sidebar-gap) * 2) !important;
      transition: padding-left 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .main-footer {
      margin-left: calc(var(--sidebar-w) + var(--sidebar-gap) * 2) !important;
      transition: margin-left 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .navbar-bg,
    .main-navbar {
      left: calc(var(--sidebar-w) + var(--sidebar-gap) * 2) !important;
      transition: left 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
      width: calc(100% - (var(--sidebar-w) + var(--sidebar-gap) * 2)) !important;
    }

    /* ===================================================
       NAVBAR
    =================================================== */
    .navbar-bg  { background: #f0f4f2 !important; }
    .main-navbar {
      background: transparent !important;
      box-shadow: none !important;
      border-bottom: none !important;
      padding: 8px 16px !important;
    }

    .navbar-inner {
      background: #fff;
      border-radius: 12px;
      padding: 6px 14px;
      box-shadow: var(--shadow-sm);
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
      border: 1px solid rgba(0,0,0,0.04);
    }

    /* Search box in navbar */
    .navbar-search-wrap {
      flex: 1;
      max-width: 420px;
      position: relative;
    }

    .navbar-search-input {
      width: 100%;
      border: 1.5px solid #e5e7eb;
      border-radius: 10px;
      padding: 7px 14px 7px 36px;
      font-size: 13px;
      color: #374151;
      background: #f9fafb;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .navbar-search-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(26,158,92,0.12);
      background: #fff;
    }

    .navbar-search-icon {
      position: absolute;
      left: 11px; top: 50%;
      transform: translateY(-50%);
      color: #9ca3af; font-size: 12px;
    }

    /* Search results dropdown */
    .search-results-dropdown {
      position: absolute;
      top: calc(100% + 8px);
      left: 0; right: 0;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 12px 40px rgba(0,0,0,0.14);
      border: 1px solid #e5e7eb;
      z-index: 9999;
      overflow: hidden;
      max-height: 320px;
      overflow-y: auto;
      display: none;
    }

    .search-results-dropdown.active { display: block; }

    .search-result-item {
      display: flex; align-items: center; gap: 12px;
      padding: 10px 14px;
      cursor: pointer;
      transition: background 0.15s;
      border-bottom: 1px solid #f3f4f6;
      text-decoration: none !important;
    }

    .search-result-item:last-child { border-bottom: none; }
    .search-result-item:hover { background: #f9fafb; }

    .search-result-icon {
      width: 34px; height: 34px; border-radius: 8px;
      background: var(--primary-light);
      display: flex; align-items: center; justify-content: center;
      color: var(--primary); font-size: 13px; flex-shrink: 0;
    }

    .search-result-name { font-size: 13px; font-weight: 600; color: #1f2937; }
    .search-result-addr { font-size: 11px; color: #6b7280; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .search-result-empty {
      padding: 20px 16px; text-align: center;
      color: #9ca3af; font-size: 13px;
    }

    .search-result-footer {
      padding: 9px 14px;
      background: #f9fafb;
      border-top: 1px solid #f0f0f0;
      text-align: center;
    }

    .search-result-footer a {
      font-size: 12px; color: var(--primary); font-weight: 600;
      text-decoration: none;
    }

    /* Navbar right user */
    .navbar-user-btn {
      display: flex; align-items: center; gap: 8px;
      background: none; border: none; cursor: pointer;
      padding: 4px 8px; border-radius: 10px;
      transition: background 0.15s;
    }

    .navbar-user-btn:hover { background: #f3f4f6; }

    .navbar-user-avatar {
      width: 32px; height: 32px; border-radius: 9px;
      background: var(--gradient);
      display: flex; align-items: center; justify-content: center;
      font-size: 13px; color: #fff; flex-shrink: 0;
    }

    .navbar-user-info .user-name { font-size: 13px; font-weight: 600; color: #1f2937; line-height: 1.2; }
    .navbar-user-info .user-role { font-size: 10px; color: #6b7280; }

    /* ===================================================
       SECTION / CONTENT
    =================================================== */
    .main-content { background: #f0f4f2 !important; }

    .section-header {
      background: transparent !important;
      border-bottom: none !important;
      padding: 16px 20px 0 !important;
    }

    .section-header h4 {
      font-weight: 700 !important;
      font-size: 18px !important;
      color: #1f2937 !important;
      margin-bottom: 0 !important;
    }

    .section-body { padding: 12px 20px 20px !important; }

    /* ===================================================
       CARDS
    =================================================== */
    .card {
      border: none !important;
      border-radius: var(--radius) !important;
      box-shadow: var(--shadow-sm) !important;
      background: #fff !important;
      transition: box-shadow 0.2s !important;
    }

    .card:hover { box-shadow: var(--shadow-md) !important; }

    .card-header {
      border-radius: var(--radius) var(--radius) 0 0 !important;
      border-bottom: 1px solid #f3f7f5 !important;
      background: #fff !important;
      padding: 15px 20px !important;
    }

    .card-header h4 {
      font-weight: 600 !important; font-size: 15px !important;
      color: #1f2937 !important; margin: 0 !important;
    }

    /* Primary colored cards */
    .card-primary > .card-header {
      background: var(--gradient) !important;
      color: #fff !important; border-bottom: none !important;
    }
    .card-primary > .card-header h4 { color: #fff !important; }

    /* ===================================================
       BUTTONS — GREEN THEME
    =================================================== */
    .btn-primary {
      background: var(--gradient) !important;
      border-color: var(--primary) !important;
      border-radius: 8px !important;
      font-weight: 600 !important;
      font-size: 13px !important;
      box-shadow: 0 4px 14px rgba(26,158,92,0.3) !important;
      transition: all 0.2s !important;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #147a46, #0a7a70) !important;
      box-shadow: 0 6px 20px rgba(26,158,92,0.4) !important;
      transform: translateY(-1px) !important;
    }

    .btn-outline-primary {
      color: var(--primary) !important;
      border-color: var(--primary) !important;
      border-radius: 8px !important;
      font-size: 13px !important;
    }

    .btn-outline-primary:hover {
      background: var(--primary) !important;
      color: #fff !important;
    }

    /* ===================================================
       FORM CONTROLS
    =================================================== */
    .form-control:focus {
      border-color: var(--primary) !important;
      box-shadow: 0 0 0 3px rgba(26,158,92,0.12) !important;
    }

    /* ===================================================
       ALERTS
    =================================================== */
    .alert-success { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; border-radius: 10px; }
    .alert-danger  { background: #fef2f2; border-color: #fecaca; color: #dc2626; border-radius: 10px; }
    .alert-info    { background: #f0fdfa; border-color: #99f6e4; color: #0f766e; border-radius: 10px; }

    /* ===================================================
       BADGES / PILLS
    =================================================== */
    .badge-primary { background: var(--primary) !important; }

    /* ===================================================
       TABLE
    =================================================== */
    .table thead th {
      background: #f0fdf4 !important;
      color: var(--primary-dark) !important;
      font-weight: 600 !important;
      font-size: 12px !important;
      border-bottom: 2px solid #d1fae5 !important;
    }

    /* ===================================================
       NAVBAR DROPDOWN
    =================================================== */
    .navbar-dropdown {
      position: absolute;
      right: 0; top: calc(100% + 8px);
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 12px 40px rgba(0,0,0,0.13);
      border: 1px solid #e5e7eb;
      min-width: 200px;
      padding: 8px;
      z-index: 9999;
      display: none;
    }

    .navbar-dropdown.active { display: block; }

    .navbar-dropdown-header {
      padding: 8px 10px 10px;
      border-bottom: 1px solid #f3f4f6;
      margin-bottom: 4px;
    }

    .navbar-dropdown-header .d-name { font-weight: 600; font-size: 13px; color: #1f2937; }
    .navbar-dropdown-header .d-email { font-size: 11px; color: #6b7280; }

    .navbar-dropdown-item {
      display: flex; align-items: center; gap: 8px;
      padding: 8px 10px;
      border-radius: 8px;
      font-size: 13px; font-weight: 500; color: #374151;
      text-decoration: none !important;
      transition: background 0.15s;
      cursor: pointer;
    }

    .navbar-dropdown-item:hover { background: #f3f4f6; color: #111; }
    .navbar-dropdown-item.danger { color: #dc2626; }
    .navbar-dropdown-item.danger:hover { background: #fef2f2; }

    .navbar-dropdown-item i { width: 16px; text-align: center; font-size: 12px; }

    /* ===================================================
       FOOTER
    =================================================== */
    .main-footer {
      background: transparent !important;
      border-top: none !important;
      color: #9ca3af !important;
      font-size: 12px !important;
      padding: 16px 28px !important;
    }

    /* ===================================================
       MINI SIDEBAR (collapsed)
    =================================================== */
    body.sidebar-mini .main-sidebar { width: 62px !important; }
    body.sidebar-mini .sidebar-brand a span,
    body.sidebar-mini .sidebar-menu li > a span,
    body.sidebar-mini .sidebar-flat-link span,
    body.sidebar-mini .menu-header,
    body.sidebar-mini .sidebar-footer-info { display: none !important; }
    body.sidebar-mini .sidebar-menu li > a,
    body.sidebar-mini .sidebar-flat-link { justify-content: center !important; padding: 10px !important; }
    body.sidebar-mini .sidebar-menu li > a i,
    body.sidebar-mini .sidebar-flat-link i { margin: 0 !important; }
    body.sidebar-mini .sidebar-footer-inner { justify-content: center; }
    body.sidebar-mini .main-content,
    body.sidebar-mini .main-footer { margin-left: calc(62px + var(--sidebar-gap) * 2) !important; }
    body.sidebar-mini .main-navbar,
    body.sidebar-mini .navbar-bg { left: calc(62px + var(--sidebar-gap) * 2) !important; }

    /* Mobile */
    @media (max-width: 767px) {
      .main-sidebar {
        left: calc(-1 * var(--sidebar-w) - 20px) !important;
      }
      body.sidebar-show .main-sidebar {
        left: var(--sidebar-gap) !important;
      }
      .main-content, .main-footer { margin-left: 0 !important; }
      .main-navbar, .navbar-bg { left: 0 !important; }
    }

    /* Loading spinner for search */
    .search-spinner {
      display: none;
      width: 14px; height: 14px;
      border: 2px solid #e5e7eb;
      border-top-color: var(--primary);
      border-radius: 50%;
      animation: spin 0.6s linear infinite;
      position: absolute;
      right: 11px; top: 50%; transform: translateY(-50%);
    }

    @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }
  </style>
</head>

<body>
<div id="app">
  <div class="main-wrapper">
    <div class="navbar-bg"></div>

    <!-- ============================================================
         FLOATING SIDEBAR
    ============================================================ -->
    <div class="main-sidebar">
      <aside id="sidebar-wrapper">
        <!-- Brand -->
        <div class="sidebar-brand">
          <a href="<?= base_url('dashboard') ?>">
            <div class="sidebar-brand-icon"><i class="fas fa-map-marked-alt"></i></div>
            <span>GIS Kelontong</span>
          </a>
        </div>

        <ul class="sidebar-menu" style="flex:1; margin-bottom:0; padding-bottom:8px;">

          <!-- Menu Utama -->
          <li class="menu-header">Utama</li>
          <li>
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (uri_string()=='dashboard'?'active':'') ?>">
              <i class="fas fa-th-large"></i><span>Dashboard</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('profil') ?>" class="nav-link <?= (uri_string()=='profil'?'active':'') ?>">
              <i class="fas fa-user-circle"></i><span>Profil Saya</span>
            </a>
          </li>

          <!-- Dengan Database -->
          <li class="menu-header">Dengan Database</li>
          <li>
            <a href="<?= base_url('Lokasi/pemetaan') ?>" class="sidebar-flat-link <?= (uri_string()=='Lokasi/pemetaan'?'active':'') ?>">
              <i class="fas fa-map-marked-alt"></i><span>Peta Toko</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('Lokasi') ?>" class="sidebar-flat-link <?= (uri_string()=='Lokasi'?'active':'') ?>">
              <i class="fas fa-list-alt"></i><span>Data Lokasi</span>
            </a>
          </li>
          <?php if (session('role') == 'admin'): ?>
          <li>
            <a href="<?= base_url('Lokasi/inputLokasi') ?>" class="sidebar-flat-link <?= (uri_string()=='Lokasi/inputLokasi'?'active':'') ?>">
              <i class="fas fa-plus-circle"></i><span>Input Lokasi</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('Lokasi/laporan') ?>" class="sidebar-flat-link <?= (uri_string()=='Lokasi/laporan'?'active':'') ?>">
              <i class="fas fa-file-alt"></i><span>Laporan</span>
            </a>
          </li>
          <?php endif; ?>

          <!-- Tanpa Database -->
          <li class="menu-header">Tanpa Database</li>
          <li class="dropdown">
            <a href="#" class="nav-link has-dropdown">
              <i class="fas fa-map"></i><span>Peta Statis</span>
            </a>
            <ul class="dropdown-menu">
              <?php
              $petaMenus = [
                'Home/viewMap'      => 'View Map',
                'Home/baseMap'      => 'Base Map',
                'Home/marker'       => 'Marker',
                'Home/circle'       => 'Circle',
                'Home/polyline'     => 'Polyline',
                'Home/polygon'      => 'Polygon',
                'Home/geojson'      => 'GeoJSON',
                'Home/getcoordinate'=> 'Get Coordinate',
                'Home/geolocation'  => 'Geolocation',
              ];
              foreach ($petaMenus as $url => $label):
              ?>
              <li>
                <a class="nav-link" href="<?= base_url($url) ?>">
                  <i class="fas fa-circle" style="font-size:5px; opacity:0.4;"></i><span><?= $label ?></span>
                </a>
              </li>
              <?php endforeach; ?>
            </ul>
          </li>

        </ul>

        <!-- Sidebar footer user -->
        <div class="sidebar-footer">
          <div class="sidebar-footer-inner" onclick="window.location.href='<?= base_url('profil') ?>'">
            <div class="sidebar-footer-avatar"><i class="fas fa-user"></i></div>
            <div class="sidebar-footer-info">
              <div class="sidebar-footer-name"><?= session('nama') ?></div>
              <div class="sidebar-footer-role"><?= ucfirst(session('role')) ?></div>
            </div>
          </div>
        </div>
      </aside>
    </div>

    <!-- ============================================================
         NAVBAR
    ============================================================ -->
    <nav class="navbar main-navbar">
      <div class="navbar-inner" style="position:relative;">
        <!-- Hamburger -->
        <button id="sidebar-toggle-btn" style="background:none;border:none;padding:4px 6px;border-radius:8px;color:#374151;cursor:pointer;transition:background 0.15s;" onclick="toggleSidebar()">
          <i class="fas fa-bars" style="font-size:16px;"></i>
        </button>

        <!-- GLOBAL LIVE SEARCH -->
        <div class="navbar-search-wrap" id="navbar-search-wrap">
          <i class="fas fa-search navbar-search-icon"></i>
          <input type="text"
                 id="navbar-search"
                 class="navbar-search-input"
                 placeholder="Cari toko kelontong..."
                 autocomplete="off">
          <div class="search-spinner" id="search-spinner"></div>
          <!-- Results dropdown -->
          <div class="search-results-dropdown" id="search-results"></div>
        </div>

        <!-- Spacer -->
        <div style="flex:1;"></div>

        <!-- User Dropdown -->
        <div style="position:relative;">
          <button class="navbar-user-btn" onclick="toggleUserDropdown()">
            <div class="navbar-user-avatar"><i class="fas fa-user" style="font-size:13px;"></i></div>
            <div class="navbar-user-info d-none d-md-block">
              <div class="user-name"><?= session('nama') ?></div>
              <div class="user-role"><?= ucfirst(session('role')) ?></div>
            </div>
            <i class="fas fa-chevron-down ml-1 text-muted" style="font-size:9px;"></i>
          </button>

          <div class="navbar-dropdown" id="user-dropdown">
            <div class="navbar-dropdown-header">
              <div class="d-name"><?= session('nama') ?></div>
              <div class="d-email"><?= session('email') ?></div>
            </div>
            <a href="<?= base_url('profil') ?>" class="navbar-dropdown-item">
              <i class="fas fa-user-edit text-success"></i> Edit Profil
            </a>
            <a href="<?= base_url('auth/logout') ?>" class="navbar-dropdown-item danger">
              <i class="fas fa-sign-out-alt"></i> Logout
            </a>
          </div>
        </div>
      </div>
    </nav>

    <!-- ============================================================
         MAIN CONTENT
    ============================================================ -->
    <div class="main-content" style="background:#f0f4f2;">
      <div class="gis-page-wrap">
        <!-- Page title bar -->
        <div class="gis-page-title">
          <h4><?= isset($judul) ? $judul : '' ?></h4>
        </div>

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success alert-dismissible fade show gis-alert" role="alert">
            <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible fade show gis-alert" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
          </div>
        <?php endif; ?>

        <!-- Page content -->
        <div class="gis-page-body">
          <?php if (isset($page)) echo view($page); ?>
        </div>
      </div>
    </div>

    <footer class="main-footer">
      <div class="footer-left">
        GIS Toko Kelontong &copy; <?= date('Y') ?> — Kisaran &amp; Tanjungbalai
      </div>
    </footer>
  </div>
</div>

<!-- JS Dependencies -->
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/popper.js') ?>"></script>
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/tooltip.js') ?>"></script>
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/bootstrap/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/nicescroll/jquery.nicescroll.min.js') ?>"></script>
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/moment.min.js') ?>"></script>
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/js/stisla.js') ?>"></script>
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/js/scripts.js') ?>"></script>
<script src="<?= base_url('assets/stisla-1-2.2.0/dist/assets/js/custom.js') ?>"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Post-load override CSS — after Stisla so we win specificity -->
<style>
  /* ── Stisla strips ───────────────────────────────────── */
  .main-content {
    background: #f0f4f2 !important;
    padding-right: 0 !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
  }
  .main-content .section { padding: 0 !important; margin: 0 !important; }

  /* ── Main content: offset for fixed navbar + sidebar ── */
  /* Stisla's .main-navbar is position:fixed at top ~60px.
     We must push our content DOWN so it doesn't hide under the bar. */
  .gis-page-wrap {
    padding: 72px 20px 24px;   /* top = navbar height (~60px) + 12px breathing room */
    min-height: 100vh;
    overflow-x: hidden;        /* prevent Bootstrap row negative-margin overflow */
    box-sizing: border-box;
    width: 100%;
  }

  /* ── Page title ──────────────────────────────────────── */
  .gis-page-title {
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(0,0,0,0.07);
  }
  .gis-page-title h4 {
    font-size: 17px !important;
    font-weight: 700 !important;
    color: #1f2937 !important;
    margin: 0 !important;
  }

  /* ── Page body ───────────────────────────────────────── */
  .gis-page-body { margin-top: 10px; }

  /* Bootstrap row inside gis-page-body: must not overflow */
  .gis-page-body .row {
    margin-left: 0 !important;
    margin-right: 0 !important;
  }
  .gis-page-body .row > [class*="col-"] {
    padding-left: 8px !important;
    padding-right: 8px !important;
  }

  /* ── Flash alert ─────────────────────────────────────── */
  .gis-alert {
    border-radius: 10px;
    margin-bottom: 10px;
    font-size: 13.5px;
  }

  /* ── Navbar tighten ──────────────────────────────────── */
  .main-navbar {
    padding: 6px 20px !important; /* Matches gis-page-wrap horizontal padding */
    min-height: unset !important;
  }

  /* ── Laporan buttons: override Stisla 'a' color ──────── */
  a.btn-action { text-decoration: none !important; display: inline-flex !important; align-items: center !important; }
  a.btn-back   { color: #374151 !important; }
  a.btn-print  { color: #0d9488 !important; }
  a.btn-pdf    { color: #dc2626 !important; }
  a.btn-excel  { color: #16a34a !important; }
  a.btn-back:hover   { color: #111 !important; text-decoration: none !important; }
  a.btn-print:hover  { color: #0d9488 !important; text-decoration: none !important; }
  a.btn-pdf:hover    { color: #dc2626 !important; text-decoration: none !important; }
  a.btn-excel:hover  { color: #16a34a !important; text-decoration: none !important; }

  /* ── Fix sidebar-mini collapse offset ───────────────── */
  body.sidebar-mini .gis-page-wrap,
  body.sidebar-mini .main-footer { /* already handled by margin-left */ }
</style>

<script>
// ===== SIDEBAR TOGGLE =====
function toggleSidebar() {
  if (window.innerWidth <= 767) {
    document.body.classList.toggle('sidebar-show');
  } else {
    document.body.classList.toggle('sidebar-mini');
  }
}

// Close sidebar on mobile when clicking outside
document.addEventListener('click', function(e) {
  if (window.innerWidth <= 767) {
    var sidebar  = document.querySelector('.main-sidebar');
    var toggleBtn = document.getElementById('sidebar-toggle-btn');
    if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
      document.body.classList.remove('sidebar-show');
    }
  }
});

// ===== USER DROPDOWN =====
function toggleUserDropdown() {
  document.getElementById('user-dropdown').classList.toggle('active');
}

document.addEventListener('click', function(e) {
  var dropdown = document.getElementById('user-dropdown');
  if (!e.target.closest('.navbar-user-btn') && dropdown) {
    dropdown.classList.remove('active');
  }
});

// ===== GLOBAL LIVE SEARCH =====
var searchTimer;
var searchBase = '<?= base_url('Lokasi/searchAjax') ?>';

$('#navbar-search').on('input', function() {
  var q = $(this).val().trim();
  clearTimeout(searchTimer);

  if (q.length < 2) {
    $('#search-results').removeClass('active').html('');
    return;
  }

  $('#search-spinner').show();
  searchTimer = setTimeout(function() {
    $.getJSON(searchBase, { q: q }, function(data) {
      $('#search-spinner').hide();
      renderSearchResults(data, q);
    }).fail(function() {
      $('#search-spinner').hide();
    });
  }, 280);
});

function renderSearchResults(data, q) {
  var $box = $('#search-results');
  if (data.length === 0) {
    $box.html('<div class="search-result-empty"><i class="fas fa-search-minus mb-2" style="display:block;font-size:22px;opacity:0.3;"></i>Tidak ada hasil untuk "<strong>' + q + '</strong>"</div>').addClass('active');
    return;
  }

  var html = '';
  $.each(data, function(i, row) {
    var wilayah = (parseFloat(row.latitude) > 2.97) ? 'Kisaran' : 'Tanjungbalai';
    html += '<a href="<?= base_url('Lokasi') ?>?search=' + encodeURIComponent(row.nama_lokasi) + '" class="search-result-item">'
          + '<div class="search-result-icon"><i class="fas fa-store"></i></div>'
          + '<div style="min-width:0;flex:1;">'
          + '<div class="search-result-name">' + row.nama_lokasi + '</div>'
          + '<div class="search-result-addr"><i class="fas fa-map-marker-alt mr-1" style="color:#ef4444;font-size:9px;"></i>' + row.alamat_lokasi + ' <span style="color:#16a34a;font-size:10px;">('+wilayah+')</span></div>'
          + '</div></a>';
  });

  html += '<div class="search-result-footer"><a href="<?= base_url('Lokasi') ?>?search=' + encodeURIComponent(q) + '">Lihat semua hasil &rarr;</a></div>';
  $box.html(html).addClass('active');
}

// Close search on click outside
$(document).on('click', function(e) {
  if (!$(e.target).closest('#navbar-search-wrap').length) {
    $('#search-results').removeClass('active');
  }
});

// Close on ESC
$(document).on('keydown', function(e) {
  if (e.key === 'Escape') {
    $('#search-results').removeClass('active');
    $('#navbar-search').blur();
  }
});
</script>
</body>
</html>