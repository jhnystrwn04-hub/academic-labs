<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Daftar — GIS Toko Kelontong</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/stisla-1-2.2.0/dist/assets/modules/fontawesome/css/all.min.css') ?>">
  <style>
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0e3a1f 0%, #1a5c35 40%, #0d9488 100%);
      display: flex; align-items: center; justify-content: center;
      padding: 20px; position: relative; overflow: hidden;
    }

    body::before {
      content: '';
      position: fixed; border-radius: 50%; pointer-events: none;
      width: 500px; height: 500px;
      top: -150px; right: -150px;
      background: radial-gradient(circle, rgba(26,158,92,0.25) 0%, transparent 70%);
    }

    .register-page {
      width: 100%; max-width: 460px;
      position: relative; z-index: 1;
    }

    .login-logo { text-align: center; margin-bottom: 24px; }

    .login-logo-icon {
      width: 60px; height: 60px; border-radius: 18px;
      background: linear-gradient(135deg, #1a9e5c, #0d9488);
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 24px; color: #fff;
      box-shadow: 0 12px 32px rgba(26,158,92,0.45);
      margin-bottom: 12px;
    }

    .login-logo h1 { color: #fff; font-size: 18px; font-weight: 800; margin: 0 0 3px; }
    .login-logo p  { color: rgba(255,255,255,0.6); font-size: 12px; margin: 0; }

    .login-card {
      background: rgba(255,255,255,0.97);
      border-radius: 20px;
      padding: 28px 28px 24px;
      box-shadow: 0 24px 80px rgba(0,0,0,0.25), 0 0 0 1px rgba(255,255,255,0.1);
    }

    .login-card h4   { font-weight: 700; font-size: 18px; color: #111827; margin-bottom: 2px; }
    .login-card .subtitle { font-size: 12.5px; color: #6b7280; margin-bottom: 20px; }

    .input-group-custom { position: relative; margin-bottom: 14px; }

    .input-icon {
      position: absolute; left: 12px; top: 50%;
      transform: translateY(-50%);
      color: #9ca3af; font-size: 12px; z-index: 5;
    }

    .form-control-custom {
      width: 100%; padding: 10px 12px 10px 36px;
      border: 1.5px solid #e5e7eb; border-radius: 9px;
      font-size: 13px; color: #1f2937;
      background: #f9fafb; outline: none;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .form-control-custom:focus {
      border-color: #1a9e5c;
      box-shadow: 0 0 0 3px rgba(26,158,92,0.12);
      background: #fff;
    }

    .form-control-custom.is-invalid { border-color: #ef4444 !important; }
    .invalid-msg { font-size: 11px; color: #ef4444; margin-top: 4px; display: block; }

    .form-label-custom { font-size: 12px; font-weight: 600; color: #374151; display: block; margin-bottom: 5px; }

    .row-half { display: flex; gap: 12px; }
    .row-half > div { flex: 1; }

    .note-box {
      background: #f0fdf4; border: 1px solid #bbf7d0;
      border-radius: 8px; padding: 9px 12px;
      font-size: 12px; color: #15803d;
      display: flex; align-items: center; gap: 7px;
      margin-bottom: 16px;
    }

    .btn-register {
      width: 100%; padding: 11px;
      background: linear-gradient(135deg, #1a9e5c, #0d9488);
      color: #fff; border: none; border-radius: 10px;
      font-size: 13.5px; font-weight: 700; cursor: pointer;
      box-shadow: 0 6px 20px rgba(26,158,92,0.35);
      transition: all 0.2s; margin-top: 4px;
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }

    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(26,158,92,0.45);
    }

    .login-bottom { text-align: center; margin-top: 16px; font-size: 13px; color: rgba(255,255,255,0.7); }
    .login-bottom a { color: #fff; font-weight: 600; text-decoration: none; }
    .login-bottom a:hover { text-decoration: underline; }

    .login-footer { text-align: center; margin-top: 12px; font-size: 11px; color: rgba(255,255,255,0.35); }
  </style>
</head>
<body>
  <div class="register-page">
    <div class="login-logo">
      <div class="login-logo-icon"><i class="fas fa-map-marked-alt"></i></div>
      <h1>GIS Toko Kelontong</h1>
      <p>Buat akun baru untuk mengakses sistem</p>
    </div>

    <div class="login-card">
      <h4>Buat Akun Baru ✨</h4>
      <p class="subtitle">Isi formulir di bawah untuk mendaftar</p>

      <?php helper('form'); ?>
      <form method="POST" action="<?= base_url('auth/prosesRegister') ?>">
        <?= csrf_field() ?>

        <!-- Nama -->
        <div>
          <label class="form-label-custom">Nama Lengkap</label>
          <div class="input-group-custom">
            <i class="fas fa-user input-icon"></i>
            <input type="text" name="nama" class="form-control-custom <?= $validation->hasError('nama') ? 'is-invalid' : '' ?>"
                   placeholder="Nama lengkap Anda" value="<?= old('nama') ?>" autofocus>
          </div>
          <?php if ($validation->hasError('nama')): ?>
            <span class="invalid-msg"><i class="fas fa-exclamation-circle mr-1"></i><?= $validation->getError('nama') ?></span>
          <?php endif; ?>
        </div>

        <!-- Email -->
        <div>
          <label class="form-label-custom">Email</label>
          <div class="input-group-custom">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-control-custom <?= $validation->hasError('email') ? 'is-invalid' : '' ?>"
                   placeholder="email@contoh.com" value="<?= old('email') ?>">
          </div>
          <?php if ($validation->hasError('email')): ?>
            <span class="invalid-msg"><i class="fas fa-exclamation-circle mr-1"></i><?= $validation->getError('email') ?></span>
          <?php endif; ?>
        </div>

        <!-- Password & Konfirmasi -->
        <div class="row-half">
          <div>
            <label class="form-label-custom">Password</label>
            <div class="input-group-custom">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" name="password" class="form-control-custom <?= $validation->hasError('password') ? 'is-invalid' : '' ?>"
                     placeholder="Min. 6 karakter">
            </div>
            <?php if ($validation->hasError('password')): ?>
              <span class="invalid-msg"><?= $validation->getError('password') ?></span>
            <?php endif; ?>
          </div>
          <div>
            <label class="form-label-custom">Konfirmasi</label>
            <div class="input-group-custom">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" name="pass_confirm" class="form-control-custom <?= $validation->hasError('pass_confirm') ? 'is-invalid' : '' ?>"
                     placeholder="Ulangi password">
            </div>
            <?php if ($validation->hasError('pass_confirm')): ?>
              <span class="invalid-msg"><?= $validation->getError('pass_confirm') ?></span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Info role -->
        <div class="note-box">
          <i class="fas fa-info-circle"></i>
          Akun baru mendapat akses sebagai <strong>Pengguna</strong>
        </div>

        <button type="submit" class="btn-register">
          <i class="fas fa-user-plus"></i> Buat Akun
        </button>
      </form>
    </div>

    <div class="login-bottom">
      Sudah punya akun?
      <a href="<?= base_url('auth/login') ?>">Masuk di sini</a>
    </div>

    <div class="login-footer">GIS Toko Kelontong &copy; <?= date('Y') ?></div>
  </div>
</body>
</html>
