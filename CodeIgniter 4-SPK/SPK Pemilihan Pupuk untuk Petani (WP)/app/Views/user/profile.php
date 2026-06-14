<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
                <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-success text-white border-0 pt-4 pb-3 text-center" style="background: linear-gradient(135deg, #16a34a, #15803d);">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama']) ?>&background=ffffff&color=16a34a&size=100" alt="Avatar" class="rounded-circle shadow-sm mb-3 border" style="border-width: 3px !important;">
                <h4 class="font-weight-bold mb-0"><?= esc($user['nama']) ?></h4>
                <p class="mb-0 text-white-50"><?= esc($user['email']) ?> &bull; <?= ucfirst(esc($user['role'])) ?></p>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= base_url('profile/update') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <h6 class="font-weight-bold text-success mb-3 border-bottom pb-2">Edit Informasi Pribadi</h6>
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-muted small">NAMA LENGKAP</label>
                        <div class="input-group shadow-sm" style="border-radius: 8px; overflow:hidden;">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0 border-0"><i class="fas fa-user text-muted"></i></span>
                            </div>
                            <input type="text" class="form-control border-left-0 border-0 bg-light" name="nama" value="<?= old('nama', $user['nama']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-muted small">ALAMAT EMAIL (USERNAME)</label>
                        <div class="input-group shadow-sm" style="border-radius: 8px; overflow:hidden;">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0 border-0"><i class="fas fa-envelope text-muted"></i></span>
                            </div>
                            <input type="email" class="form-control border-left-0 border-0 bg-light" name="email" value="<?= old('email', $user['email']) ?>" required>
                        </div>
                    </div>
                    
                    <h6 class="font-weight-bold text-success mt-5 mb-3 border-bottom pb-2">Keamanan & Autentikasi</h6>
                    <div class="alert alert-warning border-0" style="border-radius: 8px; font-size: 0.9rem;">
                        <i class="fas fa-info-circle mr-1"></i> Biarkan kolom kata sandi kosong jika Anda tidak ingin mengubahnya.
                    </div>
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-muted small">KATA SANDI BARU</label>
                        <div class="input-group shadow-sm" style="border-radius: 8px; overflow:hidden;">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0 border-0"><i class="fas fa-lock text-muted"></i></span>
                            </div>
                            <input type="password" class="form-control border-left-0 border-0 bg-light" name="password" placeholder="Masukkan minimal 6 karakter">
                        </div>
                    </div>
                    
                    <div class="text-right mt-5">
                        <button type="submit" class="btn btn-success px-4 py-2 font-weight-bold shadow-sm w-100" style="border-radius: 8px;">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
