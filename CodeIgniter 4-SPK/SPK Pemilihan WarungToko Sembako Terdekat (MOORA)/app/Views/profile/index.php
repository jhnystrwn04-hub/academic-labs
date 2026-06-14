<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                <i class="fa-solid fa-user-circle text-muted" style="font-size: 5rem;"></i>
                <h4 class="fw-bold mt-3 mb-1">Profil Saya</h4>
                <p class="text-muted">Perbarui informasi akun Anda di sini.</p>
            </div>
            <div class="card-body p-4">
                <?php if (session()->has('errors')): ?>
                    <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                        <ul class="mb-0">
                            <?php foreach (session('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <form action="<?= base_url('/profile/update') ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control bg-light" name="nama" value="<?= old('nama', $user['nama']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email (Username)</label>
                        <input type="email" class="form-control bg-light" name="email" value="<?= old('email', $user['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role Akun</label>
                        <input type="text" class="form-control" value="<?= strtoupper(esc($user['role'])) ?>" readonly disabled>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-lock me-2"></i> Ganti Password</h6>
                    <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengganti password.</p>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password Baru</label>
                        <input type="password" class="form-control bg-light" name="password" placeholder="Minimal 6 karakter...">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primer shadow-sm py-2 fw-semibold">SIMPAN PERUBAHAN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
