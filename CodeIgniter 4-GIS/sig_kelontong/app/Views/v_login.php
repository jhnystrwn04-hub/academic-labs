<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Masuk — GIS Toko Kelontong</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/fontawesome/css/all.min.css') ?>">
  <style>
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0e3a1f 0%, #1a5c35 40%, #0d9488 100%);
      display: flex; align-items: center; justify-content: center;
      padding: 20px;
      position: relative; overflow: hidden;
    }

    /* Background decorative circles */
    body::before, body::after {
      content: '';
      position: fixed;
      border-radius: 50%;
      pointer-events: none;
    }
    body::before {
      width: 500px; height: 500px;
      top: -150px; right: -150px;
      background: radial-gradient(circle, rgba(26,158,92,0.25) 0%, transparent 70%);
    }
    body::after {
      width: 400px; height: 400px;
      bottom: -100px; left: -100px;
      background: radial-gradient(circle, rgba(13,148,136,0.2) 0%, transparent 70%);
    }

    .login-page {
      width: 100%;
      max-width: 400px;
      position: relative; z-index: 1;
    }

    /* Logo area */
    .login-logo {
      text-align: center;
      margin-bottom: 28px;
    }

    .login-logo-icon {
      width: 68px; height: 68px; border-radius: 20px;
      background: linear-gradient(135deg, #1a9e5c, #0d9488);
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 28px; color: #fff;
      box-shadow: 0 12px 32px rgba(26,158,92,0.45);
      margin-bottom: 14px;
    }

    .login-logo h1 {
      color: #fff; font-size: 20px; font-weight: 800;
      margin: 0 0 4px; letter-spacing: -0.3px;
    }

    .login-logo p {
      color: rgba(255,255,255,0.6); font-size: 13px; margin: 0;
    }

    /* Card */
    .login-card {
      background: rgba(255,255,255,0.97);
      border-radius: 20px;
      padding: 32px 32px 28px;
      box-shadow: 0 24px 80px rgba(0,0,0,0.25), 0 0 0 1px rgba(255,255,255,0.1);
    }

    .login-card h4 {
      font-weight: 700; font-size: 20px; color: #111827;
      margin-bottom: 4px;
    }

    .login-card .subtitle {
      font-size: 13px; color: #6b7280; margin-bottom: 24px;
    }

    /* Inputs */
    .input-group-custom {
      position: relative; margin-bottom: 16px;
    }

    .input-icon {
      position: absolute; left: 13px; top: 50%;
      transform: translateY(-50%);
      color: #9ca3af; font-size: 13px; z-index: 5;
    }

    .form-control-custom {
      width: 100%; padding: 11px 14px 11px 38px;
      border: 1.5px solid #e5e7eb; border-radius: 10px;
      font-size: 13.5px; color: #1f2937;
      background: #f9fafb;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .form-control-custom:focus {
      border-color: #1a9e5c;
      box-shadow: 0 0 0 3px rgba(26,158,92,0.12);
      background: #fff;
    }

    .form-label-custom {
      font-size: 12.5px; font-weight: 600; color: #374151;
      display: block; margin-bottom: 6px;
    }

    /* Submit button */
    .btn-login {
      width: 100%; padding: 12px;
      background: linear-gradient(135deg, #1a9e5c, #0d9488);
      color: #fff; border: none; border-radius: 10px;
      font-size: 14px; font-weight: 700; cursor: pointer;
      box-shadow: 0 6px 20px rgba(26,158,92,0.35);
      transition: all 0.2s; margin-top: 8px;
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(26,158,92,0.45);
    }

    /* Flash alert */
    .flash-alert {
      border-radius: 10px; padding: 10px 14px; margin-bottom: 18px;
      font-size: 13px; display: flex; align-items: center; gap: 8px;
    }

    .flash-error   { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
    .flash-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; }

    /* Bottom links */
    .login-bottom { text-align: center; margin-top: 20px; font-size: 13px; color: rgba(255,255,255,0.7); }
    .login-bottom a { color: #fff; font-weight: 600; text-decoration: none; }
    .login-bottom a:hover { text-decoration: underline; }

    /* Footer */
    .login-footer {
      text-align: center; margin-top: 16px;
      font-size: 11px; color: rgba(255,255,255,0.35);
    }
  </style>
</head>
<body>
  <div class="login-page">
    <!-- Logo -->
    <div class="login-logo">
      <div class="login-logo-icon"><i class="fas fa-map-marked-alt"></i></div>
      <h1>GIS Toko Kelontong</h1>
      <p>Pemetaan Wilayah Kisaran &amp; Tanjungbalai</p>
    </div>

    <!-- Card -->
    <div class="login-card">
      <h4>Selamat Datang 👋</h4>
      <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="flash-alert flash-error">
          <i class="fas fa-exclamation-circle"></i>
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('success')): ?>
        <div class="flash-alert flash-success">
          <i class="fas fa-check-circle"></i>
          <?= session()->getFlashdata('success') ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?= base_url('auth/prosesLogin') ?>">
        <?= csrf_field() ?>

        <div>
          <label class="form-label-custom">Email</label>
          <div class="input-group-custom">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" id="email"
                   class="form-control-custom"
                   placeholder="admin@gis.com"
                   value="<?= old('email') ?>" required autofocus>
          </div>
        </div>

        <div>
          <label class="form-label-custom">Password</label>
          <div class="input-group-custom">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="password" id="password"
                   class="form-control-custom"
                   placeholder="••••••••" required>
          </div>
        </div>

        <button type="submit" class="btn-login">
          <i class="fas fa-sign-in-alt"></i> Masuk
        </button>
      </form>
    </div>

    <div class="login-bottom">
      Belum punya akun?
      <a href="<?= base_url('auth/register') ?>">Daftar di sini</a>
    </div>

    <div class="login-footer">GIS Toko Kelontong &copy; <?= date('Y') ?></div>
  </div>
</body>
</html>
