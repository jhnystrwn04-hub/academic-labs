<div class="row justify-content-center">
  <div class="col-lg-7 col-md-9">
    <div class="card" style="border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,0.08);">
      <div class="card-body p-4">

        <!-- Avatar + nama -->
        <div class="text-center mb-4">
          <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#3563e9,#6366f1);
                      display:flex;align-items:center;justify-content:center;
                      margin:0 auto 12px;font-size:32px;color:#fff;">
            <i class="fas fa-user"></i>
          </div>
          <h5 style="font-weight:700;color:#1f2937;"><?= session('nama') ?></h5>
          <span style="background:#eff6ff;color:#3563e9;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:600;">
            <?= ucfirst(session('role')) ?>
          </span>
        </div>

        <!-- Flash -->
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
          </div>
        <?php endif; ?>

        <?php helper('form'); ?>
        <?= form_open('profil/update') ?>
        <?= csrf_field() ?>

        <div class="form-group">
          <label class="font-weight-600" style="font-size:13px;color:#374151;">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : '' ?>"
                 value="<?= old('nama', session('nama')) ?>"
                 style="border-radius:8px;">
          <div class="invalid-feedback"><?= $validation->getError('nama') ?></div>
        </div>

        <div class="form-group">
          <label class="font-weight-600" style="font-size:13px;color:#374151;">Email</label>
          <input type="email" name="email" class="form-control <?= ($validation->hasError('email')) ? 'is-invalid' : '' ?>"
                 value="<?= old('email', session('email')) ?>"
                 style="border-radius:8px;">
          <div class="invalid-feedback"><?= $validation->getError('email') ?></div>
        </div>

        <hr>
        <p class="text-muted" style="font-size:12px;">
          <i class="fas fa-lock mr-1"></i>Isi bagian ini hanya jika ingin mengganti password. Kosongkan jika tidak.
        </p>

        <div class="form-group">
          <label class="font-weight-600" style="font-size:13px;color:#374151;">Password Baru</label>
          <input type="password" name="password" class="form-control <?= ($validation->hasError('password')) ? 'is-invalid' : '' ?>"
                 placeholder="Kosongkan jika tidak ingin ganti"
                 style="border-radius:8px;">
          <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
        </div>

        <div class="form-group">
          <label class="font-weight-600" style="font-size:13px;color:#374151;">Konfirmasi Password Baru</label>
          <input type="password" name="pass_confirm" class="form-control <?= ($validation->hasError('pass_confirm')) ? 'is-invalid' : '' ?>"
                 placeholder="Ulangi password baru"
                 style="border-radius:8px;">
          <div class="invalid-feedback"><?= $validation->getError('pass_confirm') ?></div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
          <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary" style="border-radius:8px;">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
          </a>
          <button type="submit" class="btn btn-primary" style="border-radius:8px;padding:8px 24px;">
            <i class="fas fa-save mr-1"></i>Simpan Perubahan
          </button>
        </div>

        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
