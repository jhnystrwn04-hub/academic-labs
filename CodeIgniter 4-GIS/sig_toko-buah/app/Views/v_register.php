<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register - GIS Toko Buah</title>
    <link rel="stylesheet" href="<?= base_url('assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png') ?>" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth">
                <div class="row flex-grow">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left p-5 shadow-lg">
                            <div class="brand-logo mb-4">
                                <h2 class="text-primary font-weight-bold">GIS Toko Buah</h2>
                            </div>
                            <h4>Pengguna Baru?</h4>
                            <h6 class="font-weight-light">Mendaftar sangat mudah dan cepat.</h6>

                            <?php $errors = session()->getFlashdata('errors'); ?>
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger mt-3">
                                    <ul class="mb-0">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= esc($error) ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            <?php endif ?>

                            <form class="pt-3" action="<?= base_url('auth/prosesRegister') ?>" method="POST">
                                <div class="form-group">
                                    <input type="text" name="nama" class="form-control form-control-lg" placeholder="Nama Lengkap" value="<?= old('nama') ?>">
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" value="<?= old('email') ?>">
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Password">
                                </div>
                                <div class="form-group">
                                    <input type="password" name="confirm_password" class="form-control form-control-lg" placeholder="Konfirmasi Password">
                                </div>
                                <div class="mt-3 d-grid gap-2">
                                    <button type="submit" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">Buat Akun</button>
                                </div>
                                <div class="text-center mt-3 text-muted">
                                    <small>Catatan: Akun baru mendapat akses sebagai Pengguna.</small>
                                </div>
                                <div class="text-center mt-4 font-weight-light"> 
                                    Sudah punya akun? <a href="<?= base_url('auth/login') ?>" class="text-primary">Masuk di sini</a>
                                </div>
                            </form>
                            <div class="text-center mt-4">
                                <small class="text-muted">GIS Toko Buah &copy; <?= date('Y') ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/vendors/js/vendor.bundle.base.js') ?>"></script>
    <script src="<?= base_url('assets/js/off-canvas.js') ?>"></script>
    <script src="<?= base_url('assets/js/misc.js') ?>"></script>
</body>
</html>