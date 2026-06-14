<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-12 overflow-hidden">
                <div class="bg-amber-600 text-center py-4" style="background-color: #d97706;">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama'] ?? 'Admin') ?>&background=ffffff&color=d97706&rounded=true&size=100" alt="Avatar" class="img-fluid rounded-circle border border-white border-4 shadow-sm" style="border-width: 4px;">
                </div>
                <div class="card-body text-center pt-4 pb-4">
                    <h5 class="font-weight-bold text-dark mb-1"><?= esc($user['nama'] ?? 'Administrator') ?></h5>
                    <p class="text-muted mb-3"><?= esc($user['email'] ?? 'admin@spkberas.com') ?></p>
                    <span class="badge px-3 py-2 text-uppercase" style="background-color: #fef3c7; color: #b45309; letter-spacing: 1px;">
                        <i class="fas fa-user-shield mr-1"></i> <?= esc($user['role'] ?? 'Admin') ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm rounded-12 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-id-card text-warning mr-2" style="color: #d97706 !important;"></i> Detail Informasi</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('profile/update') ?>" method="POST">
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label font-weight-bold text-muted">Nama Lengkap</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama" class="form-control font-weight-bold" value="<?= esc($user['nama'] ?? 'Administrator') ?>" required>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label font-weight-bold text-muted">Email</label>
                            <div class="col-sm-9">
                                <input type="email" name="email" class="form-control font-weight-bold" value="<?= esc($user['email'] ?? 'admin@spkberas.com') ?>" required>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label font-weight-bold text-muted">Password Baru</label>
                            <div class="col-sm-9">
                                <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin mengubah password">
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label font-weight-bold text-muted">Hak Akses</label>
                            <div class="col-sm-9">
                                <input type="text" readonly class="form-control-plaintext text-dark font-weight-bold text-uppercase" value="<?= esc($user['role'] ?? 'Admin') ?>">
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label font-weight-bold text-muted">Status Akun</label>
                            <div class="col-sm-9">
                                <div class="d-flex align-items-center h-100">
                                    <span class="text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i> Aktif</span>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning font-weight-bold text-white shadow-sm" style="background-color: #d97706; border-color: #d97706;">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
