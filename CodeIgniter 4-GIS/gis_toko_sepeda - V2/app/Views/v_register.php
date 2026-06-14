<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register - GIS Toko Sepeda</title>
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/assets/css/custom_light_theme.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/dist/assets/images/favicon.png') ?>" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
      .login-half-bg {
        background: url('https://images.unsplash.com/photo-1485965120184-e220f721d03e?q=80&w=1000&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        min-height: 100vh;
      }
      .login-form-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #ffffff;
      }
      .login-card {
        width: 100%;
        max-width: 550px;
        padding: 40px;
        border: none !important;
        box-shadow: none !important;
      }
      .brand-logo-text {
        font-family: 'Outfit', sans-serif;
        color: #198754;
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 30px;
      }
    </style>
  </head>
  <body>
    <div class="container-fluid m-0 p-0">
      <div class="row w-100 m-0">
        <!-- Image Column -->
        <div class="col-lg-5 d-none d-lg-block login-half-bg"></div>
        
        <!-- Form Column -->
        <div class="col-lg-7 col-12 login-form-container">
          <div class="login-card">
            <div class="text-center">
              <h1 class="brand-logo-text">GIS Toko Sepeda</h1>
            </div>
            <h3 class="card-title text-start mb-4" style="font-family: 'Outfit', sans-serif; font-weight: 600; color: #333;">Buat Akun Baru</h3>
            
            <?php $errors = session()->getFlashdata('errors'); ?>
            
            <form action="<?= base_url('auth/prosesRegister') ?>" method="POST">
              <div class="form-group mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control p_input <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" value="<?= old('nama') ?>" placeholder="Masukkan nama lengkap">
                <?php if (isset($errors['nama'])) : ?>
                    <div class="invalid-feedback"><?= $errors['nama'] ?></div>
                <?php endif; ?>
              </div>
              <div class="form-group mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control p_input <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" placeholder="Masukkan alamat email">
                <?php if (isset($errors['email'])) : ?>
                    <div class="invalid-feedback"><?= $errors['email'] ?></div>
                <?php endif; ?>
              </div>
              <div class="row">
                  <div class="col-md-6 form-group mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control p_input <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Buat password">
                    <?php if (isset($errors['password'])) : ?>
                        <div class="invalid-feedback"><?= $errors['password'] ?></div>
                    <?php endif; ?>
                  </div>
                  <div class="col-md-6 form-group mb-3">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" class="form-control p_input <?= isset($errors['konfirmasi_password']) ? 'is-invalid' : '' ?>" placeholder="Ulangi password">
                    <?php if (isset($errors['konfirmasi_password'])) : ?>
                        <div class="invalid-feedback"><?= $errors['konfirmasi_password'] ?></div>
                    <?php endif; ?>
                  </div>
              </div>
              
              <p class="terms text-info text-center mt-2 mb-4" style="font-size: 0.85rem;"><i class="mdi mdi-information-outline"></i> Catatan: Akun baru mendapat akses sebagai Pengguna.</p>
              
              <div class="text-center d-grid gap-2 mt-3">
                <button type="submit" class="btn btn-primary btn-block enter-btn py-3" style="font-weight: 600;">Daftar Sekarang</button>
              </div>
              <p class="sign-up text-center mt-4">Sudah punya akun? <a href="<?= base_url('auth/login') ?>" style="color: #198754; font-weight: 600; text-decoration: none;">Masuk</a></p>
              
              <div class="text-center mt-4">
                <small class="text-muted">GIS Toko Sepeda &copy; <?= date('Y') ?></small>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    
    <script src="<?= base_url('assets/dist/assets/vendors/js/vendor.bundle.base.js') ?>"></script>
    <script src="<?= base_url('assets/dist/assets/js/off-canvas.js') ?>"></script>
    <script src="<?= base_url('assets/dist/assets/js/misc.js') ?>"></script>
  </body>
</html>