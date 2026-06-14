<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm text-dark">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-users-cog me-2 text-primary"></i>Manajemen User Sistem</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-user-plus me-1"></i> Tambah User
                </button>
            </div>
            <div class="card-body p-4">
                
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="alert alert-info small mb-4">
                    <i class="fas fa-info-circle me-1"></i> User yang sedang login (Anda) sengaja disembunyikan dari daftar ini untuk mencegah ketidaksengajaan menghapus atau mengubah hak akses diri sendiri.
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Username</th>
                                <th>Role / Hak Akses</th>
                                <th>Terdaftar Pada</th>
                                <th width="200" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $key => $u) : ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td class="fw-bold text-primary">@<?= $u['username'] ?></td>
                                    <td>
                                        <?php if ($u['role'] == 'admin') : ?>
                                            <span class="badge bg-danger text-uppercase">Admin</span>
                                        <?php elseif ($u['role'] == 'owner') : ?>
                                            <span class="badge bg-success text-uppercase">Owner</span>
                                        <?php else : ?>
                                            <span class="badge bg-info text-dark text-uppercase">Staff Gudang</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted"><?= date('d M Y, H:i', strtotime($u['created_at'])) ?></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-warning btn-sm btn-edit" 
                                                    data-id="<?= $u['id'] ?>" 
                                                    data-username="<?= $u['username'] ?>"
                                                    data-role="<?= $u['role'] ?>"
                                                    data-bs-toggle="modal" data-bs-target="#modalEdit" title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <button class="btn btn-secondary btn-sm btn-reset"
                                                    data-id="<?= $u['id'] ?>" 
                                                    data-username="<?= $u['username'] ?>"
                                                    data-bs-toggle="modal" data-bs-target="#modalReset" title="Reset Password">
                                                <i class="fas fa-key"></i>
                                            </button>

                                            <a href="<?= base_url('users/delete/' . $u['id']) ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus user @<?= $u['username'] ?> secara permanen?')" title="Hapus User">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($users)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada user lain yang terdaftar di sistem.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= base_url('users/store') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="tanpa spasi, misal: joni_gudang" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Role / Hak Akses</label>
                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="staff_gudang">Staff Gudang (Hanya Kelola Barang)</option>
                        <option value="admin">Admin (Akses Penuh)</option>
                        <option value="owner">Owner (Hanya Laporan)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan User</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="post" id="formEdit" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" name="username" id="edit_username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ubah Role</label>
                    <select name="role" id="edit_role" class="form-select" required>
                        <option value="staff_gudang">Staff Gudang</option>
                        <option value="admin">Admin</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div class="alert alert-warning small mb-0">
                    *Untuk mengubah password, gunakan tombol kunci (Reset Password) di tabel data.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Update Data</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalReset" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="post" id="formReset" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Anda akan mereset password untuk akun: <strong id="reset_username" class="text-primary"></strong></p>
                <div class="mb-3">
                    <label class="form-label fw-bold">Password Baru</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru..." required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-secondary">Simpan Password Baru</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Script untuk memindahkan data dari tombol tabel ke dalam Modal Edit
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const username = this.getAttribute('data-username');
            const role = this.getAttribute('data-role');
            
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_role').value = role;
            document.getElementById('formEdit').action = "<?= base_url('users/update') ?>/" + id;
        });
    });

    // Script untuk memindahkan data dari tombol tabel ke dalam Modal Reset Password
    document.querySelectorAll('.btn-reset').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const username = this.getAttribute('data-username');
            
            document.getElementById('reset_username').innerText = "@" + username;
            document.getElementById('formReset').action = "<?= base_url('users/reset-password') ?>/" + id;
        });
    });
</script>
<?= $this->endSection() ?>