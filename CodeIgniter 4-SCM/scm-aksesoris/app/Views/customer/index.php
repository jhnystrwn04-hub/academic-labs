<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* Premium styling for Customers page */
    .premium-card {
        background: #ffffff;
        border: none;
        border-radius: 28px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05), 0 1px 4px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .premium-card:hover {
        box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
    }
    .card-header-premium {
        background: rgba(255,255,255,0.96);
        border-bottom: 1px solid #f0f2f5;
        padding: 1.2rem 1.8rem;
    }
    .table-premium {
        margin-bottom: 0;
    }
    .table-premium > thead {
        background: #f8fafd;
        border-bottom: 1px solid #eef2f8;
    }
    .table-premium > thead th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #334155;
        padding: 1rem 1rem;
        border-bottom: none;
    }
    .table-premium > tbody tr {
        transition: background 0.2s;
        border-bottom: 1px solid #f1f5f9;
    }
    .table-premium > tbody tr:hover {
        background: #fefcf5;
    }
    .table-premium td {
        padding: 1rem 1rem;
        vertical-align: middle;
        color: #1e293b;
        font-weight: 500;
    }
    .btn-premium-primary {
        background: linear-gradient(95deg, #0f172a, #1e293b);
        border: none;
        padding: 0.5rem 1.2rem;
        border-radius: 40px;
        font-weight: 500;
        font-size: 0.8rem;
        transition: all 0.2s;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .btn-premium-primary:hover {
        transform: translateY(-1px);
        background: linear-gradient(95deg, #1e293b, #0f172a);
        box-shadow: 0 8px 15px -8px rgba(0,0,0,0.2);
    }
    .btn-outline-premium {
        border-radius: 40px;
        padding: 0.4rem 1rem;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .badge-customer {
        background: #ecfdf5;
        color: #065f46;
        padding: 6px 14px;
        border-radius: 40px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .contact-info {
        font-size: 0.85rem;
        color: #475569;
    }
    .contact-info i {
        width: 24px;
        color: #d4af37;
    }
    .action-icons .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
        margin: 0 3px;
        text-decoration: none;
    }
    .action-icons .btn-edit-icon {
        background: #ffedd5;
        color: #b45309;
    }
    .action-icons .btn-edit-icon:hover {
        background: #fed7aa;
        transform: scale(1.05);
    }
    .action-icons .btn-delete-icon {
        background: #fee2e2;
        color: #b91c1c;
    }
    .action-icons .btn-delete-icon:hover {
        background: #fecaca;
        transform: scale(1.05);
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
    .form-control-premium {
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.7rem 1rem;
        transition: 0.2s;
    }
    .form-control-premium:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
    }
    .alert-premium-custom {
        border-radius: 20px;
        background: #e6f7e6;
        border-left: 5px solid #10b981;
        color: #065f46;
        font-weight: 500;
    }
    @media (max-width: 768px) {
        .card-header-premium {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 12px;
        }
        .table-premium td, .table-premium th {
            padding: 0.75rem;
        }
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="premium-card">
            <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="fw-bold mb-0" style="color: #0f172a;">
                        <i class="fas fa-users me-2" style="color: #d4af37;"></i> Manajemen Customer
                    </h5>
                    <p class="text-muted small mt-1 mb-0">Kelola data pelanggan setia Anda</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-user-plus me-1"></i> Tambah Customer
                </button>
            </div>
            <div class="card-body p-0">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-premium-custom alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th width="60">No</th>
                                <th>Nama Customer</th>
                                <th>Kontak</th>
                                <th>Alamat</th>
                                <th width="120" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $key => $c) : ?>
                                <tr>
                                    <td><span class="fw-semibold"><?= $key + 1 ?></span></td>
                                    <td>
                                        <div class="badge-customer">
                                            <i class="fas fa-user-circle"></i> <?= esc($c['nama']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <div><i class="fas fa-phone-alt me-1"></i> <?= esc($c['no_hp'] ?: '-') ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <i class="fas fa-location-dot me-1"></i> <?= esc($c['alamat'] ?: '-') ?>
                                        </div>
                                    </td>
                                    <td class="text-center action-icons">
                                        <button class="btn-icon btn-edit-icon" 
                                                data-id="<?= $c['id'] ?>" 
                                                data-nama="<?= esc($c['nama']) ?>"
                                                data-hp="<?= esc($c['no_hp']) ?>"
                                                data-alamat="<?= esc($c['alamat']) ?>"
                                                data-bs-toggle="modal" data-bs-target="#modalEdit"
                                                title="Edit Customer">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <a href="<?= base_url('customers/delete/' . $c['id']) ?>" 
                                           class="btn-icon btn-delete-icon" 
                                           onclick="return confirm('Hapus customer ini? Data penjualan terkait juga akan terpengaruh.')"
                                           title="Hapus Customer">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($customers)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-user-slash fa-2x mb-2 d-block"></i> Belum ada data customer. 
                                        <button class="btn btn-link btn-premium-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Customer Sekarang</button>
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

<!-- MODAL TAMBAH CUSTOMER PREMIUM -->
<div class="modal fade modal-premium" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('customers/store') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-plus me-2" style="color: #d4af37;"></i> Tambah Customer Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control form-control-premium" placeholder="Contoh: Aisyah Putri" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP / WA</label>
                    <input type="text" name="no_hp" class="form-control form-control-premium" placeholder="08123456789">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control form-control-premium" rows="3" placeholder="Jl. Contoh No. 123, Kota"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-outline-premium" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-premium-primary px-4">
                    <i class="fas fa-save me-1"></i> Simpan Customer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT CUSTOMER PREMIUM -->
<div class="modal fade modal-premium" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="" method="post" id="formEdit" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-edit me-2" style="color: #d4af37;"></i> Edit Data Customer
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" id="edit_nama" class="form-control form-control-premium" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP / WA</label>
                    <input type="text" name="no_hp" id="edit_hp" class="form-control form-control-premium">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="alamat" id="edit_alamat" class="form-control form-control-premium" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-outline-premium" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning text-dark fw-semibold px-4" style="border-radius: 40px;">
                    <i class="fas fa-sync-alt me-1"></i> Update Customer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Isi data ke modal edit
    document.querySelectorAll('.btn-edit-icon').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const hp = this.getAttribute('data-hp');
            const alamat = this.getAttribute('data-alamat');
            
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_hp').value = hp;
            document.getElementById('edit_alamat').value = alamat;
            document.getElementById('formEdit').action = "<?= base_url('customers/update') ?>/" + id;
        });
    });
</script>
<?= $this->endSection() ?>