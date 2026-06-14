<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <div class="d-flex align-items-center">
                    <div style="width: 50px; height: 50px; background: #eff6ff; color: #3b82f6; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-right: 15px;">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 font-weight-bold" style="color: #1e293b;">Pengaturan Profil</h4>
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">Perbarui informasi akun dan keamanan Anda</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4 mt-2">
                <?php if (session()->has('errors')) : ?>
                    <div class="alert alert-danger" style="border-radius: 10px; font-size: 0.9rem;">
                        <ul class="mb-0 pl-3">
                        <?php foreach (session('errors') as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <form action="<?= base_url('profile/update') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold" style="color: #475569; font-size: 0.95rem;">Peran Akun</label>
                        <input type="text" class="form-control" value="<?= esc(ucfirst($user['role'])) ?>" readonly style="background-color: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 10px; color: #64748b; font-weight: 500;">
                        <small class="text-muted">Peran akun tidak dapat diubah sendiri.</small>
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold" style="color: #475569; font-size: 0.95rem;">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0; color: #94a3b8;"><i class="fas fa-id-card"></i></span>
                            </div>
                            <input type="text" name="nama" class="form-control" value="<?= old('nama', $user['nama']) ?>" required style="border-radius: 0 10px 10px 0; border-color: #e2e8f0; border-left: none;">
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold" style="color: #475569; font-size: 0.95rem;">Email (Username) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0; color: #94a3b8;"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" name="email" class="form-control" value="<?= old('email', $user['email']) ?>" required style="border-radius: 0 10px 10px 0; border-color: #e2e8f0; border-left: none;">
                        </div>
                        <small class="text-muted">Email ini digunakan untuk login ke dalam sistem.</small>
                    </div>

                    <hr style="border-color: #f1f5f9; margin: 30px 0;">

                    <div class="form-group mb-4">
                        <label class="font-weight-bold" style="color: #475569; font-size: 0.95rem;">Kata Sandi Baru <small class="text-muted font-weight-normal">(Opsional)</small></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0; color: #94a3b8;"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter..." style="border-color: #e2e8f0; border-left: none;">
                            <div class="input-group-append">
                                <span class="input-group-text bg-white toggle-password" style="border-radius: 0 10px 10px 0; border-color: #e2e8f0; cursor: pointer; color: #94a3b8;"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah kata sandi.</small>
                    </div>

                    <div class="text-right mt-4">
                        <button type="submit" class="btn text-white font-weight-bold px-4 py-2" style="background-color: #3b82f6; border-radius: 10px; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.querySelector('.toggle-password');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
});
</script>



<?= $this->endSection() ?>

