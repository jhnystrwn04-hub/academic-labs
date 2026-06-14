<div class="row">
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Profil Saya</h4>
                <p class="card-description">Perbarui nama atau password akun Anda</p>
                
                <?php if (session()->getFlashdata('pesan')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('pesan') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul>
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif ?>

                <?= form_open('Profil/update') ?>
                    <div class="form-group">
                        <label>Email (Tidak dapat diubah)</label>
                        <input type="email" class="form-control" value="<?= $user['email'] ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= old('nama', $user['nama']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password Baru <span class="text-muted small">(Biarkan kosong jika tidak ingin mengubah password)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan Password Baru">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ketik ulang Password Baru">
                    </div>
                    
                    <button type="submit" class="btn btn-gradient-primary me-2"><i class="mdi mdi-content-save"></i> Simpan Perubahan</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
