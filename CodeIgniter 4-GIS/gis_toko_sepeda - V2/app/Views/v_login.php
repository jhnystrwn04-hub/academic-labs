<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - GIS Toko Sepeda</title>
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
        max-width: 450px;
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
        <div class="col-lg-6 d-none d-lg-block login-half-bg"></div>
        
        <!-- Form Column -->
        <div class="col-lg-6 col-12 login-form-container">
          <div class="login-card">
            <div class="text-center">
              <h1 class="brand-logo-text">GIS Toko Sepeda</h1>
            </div>
            <h3 class="card-title text-start mb-4" style="font-family: 'Outfit', sans-serif; font-weight: 600; color: #333;">Masuk ke Sistem</h3>
            
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success" role="alert">
                    <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/prosesLogin') ?>" method="POST">
              <div class="form-group mb-4">
                <label>Email *</label>
                <input type="email" name="email" class="form-control p_input" required autofocus value="<?= old('email') ?>" placeholder="Masukkan email Anda">
              </div>
              <div class="form-group mb-4">
                <label>Password *</label>
                <input type="password" name="password" class="form-control p_input" required placeholder="Masukkan password Anda">
              </div>
              
              <div class="text-center d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-block enter-btn py-3" style="font-weight: 600;">Masuk Sekarang</button>
              </div>
              <p class="sign-up text-center mt-4">Belum punya akun? <a href="<?= base_url('auth/register') ?>" style="color: #198754; font-weight: 600; text-decoration: none;">Daftar di sini</a></p>
              
              <div class="text-center mt-5">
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