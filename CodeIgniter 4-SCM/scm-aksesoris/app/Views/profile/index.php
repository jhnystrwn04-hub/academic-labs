<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom-0 pt-4 px-4 d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-user-edit fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Profil & Keamanan Akun</h5>
                    <small class="text-muted">Perbarui data diri, foto, dan pengaturan keamanan Anda.</small>
                </div>
            </div>
            
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success border-0 shadow-sm rounded-3">
                        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger border-0 shadow-sm rounded-3">
                        <i class="fas fa-exclamation-triangle me-2"></i> <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <h6 class="fw-bold text-secondary mb-3 pb-2 border-bottom">Foto Profil</h6>
                            <?php 
                                // Tentukan foto yang tampil (Fallback ke default.png jika kosong)
                                $foto = !empty($user['foto_profile']) ? $user['foto_profile'] : 'default.png';
                            ?>
                            <div class="mb-3 position-relative d-inline-block">
                                <img src="<?= base_url('uploads/profiles/' . $foto) ?>" 
                                     alt="Foto Profil" 
                                     class="img-thumbnail rounded-circle shadow-sm object-fit-cover" 
                                     style="width: 150px; height: 150px;">
                            </div>
                            
                            <div class="mb-3 text-start">
                                <label class="form-label small fw-semibold text-muted">Upload Foto Baru (Max 2MB)</label>
                                <input type="file" name="foto_profile" class="form-control form-control-sm" accept="image/png, image/jpeg, image/jpg">
                            </div>
                        </div>

                        <div class="col-md-8">
                            <h6 class="fw-bold text-secondary mb-3 pb-2 border-bottom">Informasi Dasar</h6>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-id-card text-muted"></i></span>
                                    <input type="text" name="nama" class="form-control" value="<?= $user['nama'] ?? '' ?>" placeholder="Masukkan nama lengkap Anda">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-dark">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control" value="<?= $user['email'] ?? '' ?>" placeholder="email@contoh.com">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold text-dark">No. Handphone</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
                                        <input type="text" name="no_hp" class="form-control" value="<?= $user['no_hp'] ?? '' ?>" placeholder="0812xxxxxx">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">Username Akun (Untuk Login)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-at"></i></span>
                                    <input type="text" name="username" class="form-control" value="<?= $user['username'] ?>" required>
                                </div>
                            </div>

                            <h6 class="fw-bold text-secondary mb-3 border-bottom pb-2 mt-4">Ubah Password <small class="text-muted fw-normal">(Kosongkan jika tidak ingin mengubah)</small></h6>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Password Saat Ini</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="old_password" class="form-control" placeholder="Masukkan password saat ini untuk verifikasi">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-dark">Password Baru</label>
                                    <input type="password" name="new_password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti password">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold text-dark">Konfirmasi Password Baru</label>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password baru">
                                </div>
                            </div>

                        </div>
                    </div> <hr class="mt-2 mb-4">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" style="border-radius: 8px;">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>