<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - GIS Toko Buah</title>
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
                            <h4>Halo! Selamat Datang</h4>
                            <h6 class="font-weight-light">Silakan masuk untuk melanjutkan.</h6>

                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger mt-3"><?= session()->getFlashdata('error') ?></div>
                            <?php endif; ?>
                            <?php if (session()->getFlashdata('pesan')): ?>
                                <div class="alert alert-success mt-3"><?= session()->getFlashdata('pesan') ?></div>
                            <?php endif; ?>

                            <form class="pt-3" action="<?= base_url('auth/prosesLogin') ?>" method="POST">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
                                </div>
                                <div class="mt-3 d-grid gap-2">
                                    <button type="submit" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">Masuk</button>
                                </div>
                                <div class="text-center mt-4 font-weight-light"> 
                                    Belum punya akun? <a href="<?= base_url('auth/register') ?>" class="text-primary">Daftar di sini</a>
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