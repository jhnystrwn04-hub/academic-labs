<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .premium-card {
        background: #ffffff;
        border: none;
        border-radius: 28px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .card-header-premium {
        background: #fff;
        border-bottom: 1px solid #f0f2f5;
        padding: 1.2rem 1.8rem;
    }
    .btn-premium-primary {
        background: linear-gradient(95deg, #0f172a, #1e293b);
        border: none;
        padding: 0.5rem 1.2rem;
        border-radius: 40px;
        font-weight: 500;
        font-size: 0.8rem;
        transition: 0.2s;
        color: white;
    }
    .btn-premium-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 15px -8px rgba(0,0,0,0.2);
        color: white;
    }
    .table-premium thead {
        background: #f8fafd;
        border-bottom: 1px solid #eef2f8;
    }
    .table-premium th {
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #334155;
        padding: 1rem;
    }
    .table-premium td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .action-icons .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 3px;
        transition: 0.15s;
    }
    .btn-edit-icon {
        background: #ffedd5;
        color: #b45309;
    }
    .btn-delete-icon {
        background: #fee2e2;
        color: #b91c1c;
    }
    .btn-edit-icon:hover, .btn-delete-icon:hover {
        transform: scale(1.05);
    }
    .alert-premium {
        border-radius: 20px;
        border-left: 5px solid #10b981;
        background: #e6f7e6;
        color: #065f46;
    }
    /* Modal Premium */
    .modal-premium .modal-content {
        border-radius: 28px;
        border: none;
        box-shadow: 0 30px 40px -20px rgba(0,0,0,0.3);
        overflow: hidden;
    }
    .modal-premium .modal-header {
        border-bottom: 1px solid #f0f2f8;
        padding: 1.2rem 1.8rem;
        background: #ffffff;
    }
    .modal-premium .modal-body {
        padding: 1.8rem;
    }
    .modal-premium .modal-footer {
        border-top: 1px solid #f0f2f8;
        padding: 1rem 1.8rem;
        background: #fefefe;
    }
    .form-control-premium, .form-select-premium {
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.7rem 1rem;
        transition: 0.2s;
    }
    .form-control-premium:focus, .form-select-premium:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
    }
    .label-premium {
        font-weight: 600;
        font-size: 0.8rem;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }
    .btn-outline-premium {
        border-radius: 40px;
        padding: 0.4rem 1rem;
        font-size: 0.75rem;
        font-weight: 500;
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
        color: #334155;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="premium-card">
            <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-truck me-2" style="color: #d4af37;"></i> Data Supplier</h5>
                    <p class="text-muted small mt-1">Kelola informasi pemasok aksesoris</p>
                </div>
                <button class="btn btn-premium-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus me-1"></i> Tambah Supplier
                </button>
            </div>
            <div class="card-body p-0">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-premium alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th width="60">No</th>
                                <th>Nama Supplier</th>
                                <th>No. HP</th>
                                <th>Alamat</th>
                                <th width="120" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($suppliers as $key => $s) : ?>
                                <tr>
                                    <td><span class="fw-semibold"><?= $key + 1 ?></span></td>
                                    <td><span class="fw-semibold"><?= esc($s['nama']) ?></span></td>
                                    <td><?= esc($s['no_hp']) ?></td>
                                    <td><?= esc($s['alamat']) ?></td>
                                    <td class="text-center action-icons">
                                        <button class="btn-icon btn-edit-icon" 
                                                data-id="<?= $s['id'] ?>" 
                                                data-nama="<?= esc($s['nama']) ?>" 
                                                data-hp="<?= esc($s['no_hp'] ?? '') ?>" 
                                                data-alamat="<?= esc($s['alamat'] ?? '') ?>"
                                                data-bs-toggle="modal" data-bs-target="#modalEdit"
                                                title="Edit Supplier">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <a href="<?= base_url('suppliers/delete/' . $s['id']) ?>" 
                                           class="btn-icon btn-delete-icon" 
                                           onclick="return confirm('Hapus supplier ini? Data pembelian terkait akan terpengaruh.')"
                                           title="Hapus Supplier">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($suppliers)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-truck fa-2x mb-2 d-block"></i> Belum ada data supplier. 
                                        <button class="btn btn-link btn-premium-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Supplier Sekarang</button>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH SUPPLIER -->
<div class="modal fade modal-premium" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('suppliers/store') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2" style="color: #d4af37;"></i> Tambah Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="label-premium">Nama Supplier</label>
                    <input type="text" name="nama" class="form-control form-control-premium" placeholder="Contoh: PT Aksesoris Jaya" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="label-premium">No. HP</label>
                    <input type="text" name="no_hp" class="form-control form-control-premium" placeholder="08123456789">
                </div>
                <div class="mb-3">
                    <label class="label-premium">Alamat</label>
                    <textarea name="alamat" class="form-control form-control-premium" rows="3" placeholder="Jl. Raya Dagang No. 123, Jakarta"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-premium" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-premium-primary px-4">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT SUPPLIER -->
<div class="modal fade modal-premium" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="" method="post" id="formEdit" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2" style="color: #d4af37;"></i> Edit Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="label-premium">Nama Supplier</label>
                    <input type="text" name="nama" id="enama" class="form-control form-control-premium" required>
                </div>
                <div class="mb-3">
                    <label class="label-premium">No. HP</label>
                    <input type="text" name="no_hp" id="ehp" class="form-control form-control-premium">
                </div>
                <div class="mb-3">
                    <label class="label-premium">Alamat</label>
                    <textarea name="alamat" id="ealamat" class="form-control form-control-premium" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-premium" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning text-dark fw-semibold px-4" style="border-radius: 40px;">Update Supplier</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-edit-icon').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('enama').value = this.dataset.nama;
            document.getElementById('ehp').value = this.dataset.hp;
            document.getElementById('ealamat').value = this.dataset.alamat;
            document.getElementById('formEdit').action = "<?= base_url('suppliers/update') ?>/" + this.dataset.id;
        });
    });
</script>
<?= $this->endSection() ?>