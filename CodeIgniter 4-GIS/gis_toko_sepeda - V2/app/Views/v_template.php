<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>GIS Toko Sepeda</title>
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/css/custom_light_theme.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/dist/assets/images/favicon.png') ?>" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>
  <body>
    <div class="container-scroller">
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
          <a class="sidebar-brand brand-logo text-white text-decoration-none" href="<?= base_url('/') ?>"><i class="mdi mdi-bike"></i> GIS Toko Sepeda</a>
          <a class="sidebar-brand brand-logo-mini text-white text-decoration-none" href="<?= base_url('/') ?>"><i class="mdi mdi-bike"></i></a>
        </div>
        <ul class="nav">
          <li class="nav-item profile">
            <div class="profile-desc">
              <div class="profile-pic">
                <div class="profile-name">
                  <h5 class="mb-0 font-weight-normal"><?= session('nama') ?></h5>
                  <span><?= session('role') == 'admin' ? 'Administrator' : 'Pengguna' ?></span>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
          </li>
          
          <li class="nav-item menu-items">
            <a class="nav-link" href="<?= base_url('/') ?>">
              <span class="menu-icon">
                <i class="mdi mdi-speedometer"></i>
              </span>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          
          
          <li class="nav-item menu-items">
            <a class="nav-link" href="#">
              <span class="menu-icon">
                <i class="mdi mdi-database"></i>
              </span>
              <span class="menu-title">Toko Sepeda</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="tema-toko">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="<?= base_url('Lokasi/pemetaan') ?>">Peta Toko Sepeda</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?= base_url('Lokasi') ?>">Data Lokasi</a></li>
                <?php if(session('role') == 'admin'): ?>
                <li class="nav-item"> <a class="nav-link" href="<?= base_url('Lokasi/inputLokasi') ?>">Input Lokasi</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?= base_url('Lokasi/laporan') ?>">Laporan</a></li>
                <?php endif; ?>
              </ul>
            </div>
          </li>
          
        </ul>
      </nav>
      <div class="container-fluid page-body-wrapper">
        <nav class="navbar p-0 fixed-top d-flex flex-row">
          <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            <a class="navbar-brand brand-logo-mini text-white" href="<?= base_url('/') ?>">GIS</a>
          </div>
          <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
              <span class="mdi mdi-menu"></span>
            </button>
            <ul class="navbar-nav w-100">
              <li class="nav-item w-100">
                <form class="nav-link mt-2 mt-md-0 d-none d-lg-flex search nav-search-field">
                  <input type="text" class="form-control" placeholder="Pencarian Cepat...">
                </form>
              </li>
            </ul>
            <ul class="navbar-nav navbar-nav-right">
              <li class="nav-item dropdown">
                <a class="nav-link" id="profileDropdown" href="#" data-bs-toggle="dropdown">
                  <div class="navbar-profile">
                    <p class="mb-0 d-none d-sm-block navbar-profile-name">Halo, <?= session('nama') ?></p>
                    <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                  </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="profileDropdown">
                  <h6 class="p-3 mb-0">Pengaturan</h6>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item preview-item" href="<?= base_url('Profile') ?>">
                    <div class="preview-thumbnail">
                      <div class="preview-icon bg-dark rounded-circle">
                        <i class="mdi mdi-settings text-success"></i>
                      </div>
                    </div>
                    <div class="preview-item-content">
                      <p class="preview-subject mb-1">Profil Saya</p>
                    </div>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item preview-item" href="<?= base_url('auth/logout') ?>">
                    <div class="preview-thumbnail">
                      <div class="preview-icon bg-dark rounded-circle">
                        <i class="mdi mdi-logout text-danger"></i>
                      </div>
                    </div>
                    <div class="preview-item-content">
                      <p class="preview-subject mb-1">Keluar</p>
                    </div>
                  </a>
                </div>
              </li>
            </ul>
            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
              <span class="mdi mdi-format-line-spacing"></span>
            </button>
          </div>
        </nav>
        <div class="main-panel">
          <div class="content-wrapper" style="min-height: calc(100vh - 130px);">
            
            <div class="row">
                <div class="col-12 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"><?= $judul ?? '' ?></h4>
                            <hr>
                            <?php if(isset($page) && $page) echo view($page); ?>
                        </div>
                    </div>
                </div>
            </div>
            
          </div>
          <footer class="footer bg-white border-top mt-4">
            <div class="d-sm-flex justify-content-center justify-content-sm-between align-items-center py-3 px-4">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block" style="font-family: 'Outfit', sans-serif;">
                &copy; <?= date('Y') ?> <b class="text-success">GIS Toko Sepeda</b>. Hak Cipta Dilindungi.
              </span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center text-muted" style="font-family: 'Outfit', sans-serif; font-size: 0.9rem;">
                Dibuat dengan <i class="mdi mdi-heart text-danger"></i> untuk wilayah Kisaran & Tanjungbalai
              </span>
            </div>
          </footer>
          </div>
        </div>
      </div>
    <script src="<?= base_url('assets/dist/assets/vendors/js/vendor.bundle.base.js') ?>"></script>
    <script src="<?= base_url('assets/dist/assets/js/off-canvas.js') ?>"></script>
    <script src="<?= base_url('assets/dist/assets/js/misc.js') ?>"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            <?php if(session()->getFlashdata('pesan')): ?>
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan') ?>', timer: 3000, showConfirmButton: false });
            <?php endif; ?>
            <?php if(session()->getFlashdata('success')): ?>
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('success') ?>', timer: 3000, showConfirmButton: false });
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                Swal.fire({ icon: 'error', title: 'Gagal!', text: '<?= session()->getFlashdata('error') ?>', timer: 4000, showConfirmButton: true });
            <?php endif; ?>
        });
    </script>
  </body>
</html>