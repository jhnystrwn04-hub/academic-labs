<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>GIS Toko Buah</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/ti-icons/css/themify-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/font-awesome/css/font-awesome.min.css') ?>">
    
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png') ?>" />

    <!-- Custom CSS untuk Floating Sidebar & Soft UI -->
    <style>
        body { background-color: #f4f7f6; }
        .sidebar {
            background: #ffffff;
            border-radius: 15px;
            margin: 20px 0 20px 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: calc(100vh - 100px) !important;
            border: none;
            overflow-y: auto;
            transition: all 0.3s ease;
        }
        .sidebar .nav { margin-top: 10px; }
        .sidebar .nav .nav-item .nav-link {
            transition: all 0.3s ease;
            margin: 0 10px;
            border-radius: 10px;
        }
        .sidebar .nav .nav-item.active > .nav-link, 
        .sidebar .nav .nav-item:hover > .nav-link {
            background-color: #f1f5fa;
            color: #b66dff;
        }
        .navbar.default-layout-navbar {
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            border-bottom: none;
        }
        .main-panel { padding-top: 20px; }
        
        /* Search Box Styles */
        .live-search-container { position: relative; width: 100%; max-width: 300px; }
        .live-search-results {
            position: absolute; top: 100%; left: 0; right: 0;
            background: white; border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            z-index: 1000; max-height: 300px; overflow-y: auto;
            display: none;
        }
        .live-search-item {
            padding: 10px 15px; border-bottom: 1px solid #eee;
            display: flex; flex-direction: column; text-decoration: none; color: #333;
        }
        .live-search-item:hover { background: #f8f9fa; text-decoration: none; }
        .live-search-title { font-weight: bold; font-size: 14px; }
        .live-search-address { font-size: 12px; color: #666; }

    </style>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="container-scroller">
        <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
                <a class="navbar-brand brand-logo" href="<?= base_url('/') ?>"><h3 class="text-primary m-0 font-weight-bold">GIS Toko Buah</h3></a>
                <a class="navbar-brand brand-logo-mini" href="<?= base_url('/') ?>"><h3 class="text-primary m-0 font-weight-bold">GIS</h3></a>
            </div>
            
            <div class="navbar-menu-wrapper d-flex align-items-stretch">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class="mdi mdi-menu"></span>
                </button>

                <!-- Navbar Search Box -->
                <div class="search-field d-none d-md-block ms-3 mt-3">
                    <div class="live-search-container">
                        <div class="input-group">
                            <div class="input-group-prepend bg-transparent">
                                <i class="input-group-text border-0 mdi mdi-magnify"></i>
                            </div>
                            <input type="text" class="form-control bg-transparent border-0 live-search-input" placeholder="Cari lokasi toko buah...">
                        </div>
                        <div class="live-search-results"></div>
                    </div>
                </div>
                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item nav-profile dropdown">
                        <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="nav-profile-img">
                                <img src="<?= base_url('assets/images/faces/face1.jpg') ?>" alt="image">
                                <span class="availability-status online"></span>
                            </div>
                            <div class="nav-profile-text">
                                <p class="mb-1 text-black"><?= session('nama') ?></p>
                            </div>
                        </a>
                        <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
                            <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                                <i class="mdi mdi-logout me-2 text-primary"></i> Logout 
                            </a>
                        </div>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
                    <span class="mdi mdi-menu"></span>
                </button>
            </div>
        </nav>

        <div class="container-fluid page-body-wrapper">
            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <!-- Sidebar Search Box (Mobile) -->
                    <li class="nav-item d-md-none mb-3 px-3">
                        <div class="live-search-container w-100">
                            <div class="input-group">
                                <input type="text" class="form-control form-control-sm border-secondary live-search-input" placeholder="Cari lokasi...">
                            </div>
                            <div class="live-search-results"></div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/') ?>">
                            <span class="menu-title">Dashboard</span>
                            <i class="mdi mdi-home menu-icon text-primary"></i>
                        </a>
                    </li>

                    <li class="nav-item nav-category"><span class="nav-link text-muted" style="font-size: 11px; font-weight: bold; padding: 5px 15px;">MENU UTAMA</span></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('Lokasi/pemetaan') ?>"><span class="menu-title">Peta Toko Buah</span><i class="mdi mdi-map menu-icon text-info"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('Lokasi') ?>"><span class="menu-title">Data Lokasi</span><i class="mdi mdi-table menu-icon text-success"></i></a></li>
                    
                    <?php if(session('role') == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('Lokasi/input') ?>"><span class="menu-title">Input Lokasi</span><i class="mdi mdi-plus-circle menu-icon text-warning"></i></a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('Lokasi/laporan') ?>"><span class="menu-title">Laporan</span><i class="mdi mdi-printer menu-icon text-danger"></i></a></li>
                    <?php endif; ?>

                    <li class="nav-item nav-category"><span class="nav-link text-muted" style="font-size: 11px; font-weight: bold; padding: 15px 15px 5px;">PENGATURAN</span></li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('Profil') ?>">
                            <span class="menu-title">Manajemen Profil</span>
                            <i class="mdi mdi-account-circle menu-icon text-secondary"></i>
                        </a>
                    </li>

                    <!-- FITUR PEMBELAJARAN (TANPA DB) DIGESER KE BAWAH -->
                    <li class="nav-item nav-category"><span class="nav-link text-muted" style="font-size: 11px; font-weight: bold; padding: 15px 15px 5px;">PEMBELAJARAN (TANPA DB)</span></li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" data-bs-toggle="collapse" href="#ui-tanpa-db" aria-expanded="false" aria-controls="ui-tanpa-db">
                            <span class="menu-title">Fitur GIS Dasar</span>
                            <i class="menu-arrow"></i>
                            <i class="mdi mdi-crosshairs-gps menu-icon text-muted"></i>
                        </a>
                        <div class="collapse" id="ui-tanpa-db">
                            <ul class="nav flex-column sub-menu">
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/viewMap') ?>">View Map</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/baseMap') ?>">Base Map</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/marker') ?>">Marker</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/circle') ?>">Circle</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/polyline') ?>">Polyline</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/polygon') ?>">Polygon</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/geojson') ?>">GeoJSON</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/getcoordinate') ?>">Get Coordinate</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('Home/geolocation') ?>">Geolocation</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title">
                            <span class="page-title-icon bg-gradient-primary text-white me-2">
                                <i class="mdi mdi-map-marker"></i>
                            </span> <?= $judul ?>
                        </h3>
                    </div>
                    
                    <?php if(isset($page)) echo view($page); ?>

                </div>

                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">GIS Toko Buah &copy; <?= date('Y') ?></span>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/vendors/js/vendor.bundle.base.js') ?>"></script>
    <script src="<?= base_url('assets/js/off-canvas.js') ?>"></script>
    <script src="<?= base_url('assets/js/misc.js') ?>"></script>
    <script src="<?= base_url('assets/js/settings.js') ?>"></script>
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- AJAX Live Search Script -->
    <script>
    $(document).ready(function() {
        let searchTimer;
        $('.live-search-input').on('keyup', function() {
            clearTimeout(searchTimer);
            let input = $(this);
            let keyword = input.val();
            let resultsContainer = input.closest('.live-search-container').find('.live-search-results');
            
            if(keyword.length > 2) {
                searchTimer = setTimeout(function() {
                    $.ajax({
                        url: "<?= base_url('api/search') ?>",
                        type: "GET",
                        data: { q: keyword },
                        dataType: "json",
                        success: function(data) {
                            resultsContainer.empty();
                            if(data.length > 0) {
                                $.each(data, function(index, item) {
                                    // Buka halaman peta tapi fokus ke koordinat ini, atau buka data edit
                                    // Untuk gampangnya, kita arahkan ke Peta Pemetaan
                                    resultsContainer.append(`
                                        <a href="<?= base_url('Lokasi/pemetaan') ?>" class="live-search-item">
                                            <span class="live-search-title">${item.nama_lokasi}</span>
                                            <span class="live-search-address">${item.alamat_lokasi}</span>
                                        </a>
                                    `);
                                });
                                resultsContainer.show();
                            } else {
                                resultsContainer.append('<div class="p-3 text-muted small">Tidak ditemukan hasil.</div>');
                                resultsContainer.show();
                            }
                        }
                    });
                }, 300); // 300ms debounce
            } else {
                resultsContainer.hide();
            }
        });

        // Hide results when clicking outside
        $(document).click(function(e) {
            if (!$(e.target).closest('.live-search-container').length) {
                $('.live-search-results').hide();
            }
        });
    });
    </script>
</body>
</html>