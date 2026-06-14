<div class="row">
    <div class="col-md-7 grid-margin stretch-card mx-auto">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-5">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 60px; height: 60px;">
                        <i class="mdi mdi-account-circle mdi-36px"></i>
                    </div>
                    <div>
                        <h4 class="card-title mb-1 font-weight-bold">Informasi Akun</h4>
                        <p class="text-muted mb-0">Perbarui profil dan kata sandi Anda</p>
                    </div>
                </div>

                <hr class="mb-4">

                <form action="<?= base_url('Profile/update') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-dark">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control form-control-lg" value="<?= old('nama', $user['nama']) ?>" required>
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-dark">Alamat Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" value="<?= old('email', $user['email']) ?>" required>
                    </div>

                    <div class="bg-light p-4 rounded mb-4" style="border: 1px solid #eef2f5;">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="mdi mdi-lock-outline"></i> Keamanan Akun</h5>
                        
                        <div class="form-group mb-3">
                            <label>Password Baru <span class="text-muted" style="font-weight: normal; font-size: 0.85rem;">(Kosongkan jika tidak ingin mengubah)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan minimal 6 karakter">
                        </div>
                        
                        <div class="form-group mb-0">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Ketik ulang password baru">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow"><i class="mdi mdi-content-save"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
