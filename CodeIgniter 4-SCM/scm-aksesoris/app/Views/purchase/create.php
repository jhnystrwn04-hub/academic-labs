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
    .form-control-premium, .form-select-premium {
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.7rem 1rem;
        transition: 0.2s;
    }
    .form-control-premium:focus, .form-select-premium:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        outline: none;
    }
    .btn-premium-primary {
        background: linear-gradient(95deg, #0f172a, #1e293b);
        border: none;
        padding: 0.6rem 1.6rem;
        border-radius: 40px;
        font-weight: 500;
        color: white;
    }
    .btn-outline-premium {
        border-radius: 40px;
        padding: 0.5rem 1.2rem;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
    .btn-outline-premium:hover {
        background: #e2e8f0;
    }
    .btn-add-row {
        border-radius: 40px;
        padding: 0.4rem 1.2rem;
        font-size: 0.75rem;
        background: #0f172a;
        color: white;
        border: none;
    }
    .btn-add-row:hover {
        background: #1e293b;
    }
    .label-premium {
        font-weight: 600;
        font-size: 0.8rem;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }
    .table-premium thead th {
        background: #f8fafd;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #334155;
        padding: 0.8rem;
    }
    .table-premium td {
        padding: 0.5rem;
        vertical-align: middle;
    }
    .remove-row-btn {
        background: #fee2e2;
        color: #b91c1c;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 12px;
        transition: 0.15s;
    }
    .remove-row-btn:hover {
        background: #fecaca;
        transform: scale(1.05);
    }
    hr {
        margin: 1rem 0;
        border-color: #eef2f8;
    }
</style>

<form action="<?= base_url('purchases/store') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row">
        <!-- Kolom Kiri: Supplier & Tanggal -->
        <div class="col-md-4 mb-4">
            <div class="premium-card h-100">
                <div class="card-header-premium">
                    <h6 class="fw-bold mb-0"><i class="fas fa-truck me-2" style="color: #d4af37;"></i> Informasi Supplier</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="label-premium">Pilih Supplier</label>
                        <select name="supplier_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($suppliers as $s) : ?>
                                <option value="<?= $s['id'] ?>"><?= esc($s['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="label-premium">Tanggal Pembelian</label>
                        <input type="date" name="tanggal" class="form-control form-control-premium" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Barang -->
        <div class="col-md-8 mb-4">
            <div class="premium-card">
                <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="fw-bold mb-0"><i class="fas fa-boxes me-2" style="color: #d4af37;"></i> Daftar Barang</h6>
                    <button type="button" class="btn btn-add-row" id="add-row">
                        <i class="fas fa-plus me-1"></i> Tambah Baris
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-premium" id="product-table">
                            <thead>
                                <tr>
                                    <th width="45%">Produk</th>
                                    <th width="20%">Qty</th>
                                    <th width="30%">Harga Beli Satuan</th>
                                    <th width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <select name="produk_id[]" class="form-select form-select-premium" required>
                                            <option value="">-- Pilih Produk --</option>
                                            <?php foreach ($products as $p) : ?>
                                                <option value="<?= $p['id'] ?>"><?= esc($p['nama_produk']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]" class="form-control form-control-premium" min="1" placeholder="0" required>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">Rp</span>
                                            <input type="number" name="harga[]" class="form-control form-control-premium" placeholder="0" required>
                                        </div>
                                    </td>
                                    <td class="text-center"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('purchases') ?>" class="btn btn-outline-premium">Batal</a>
                        <button type="submit" class="btn btn-premium-primary px-4">
                            <i class="fas fa-save me-1"></i> Simpan PO
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    // Tambah baris produk baru
    document.getElementById('add-row').addEventListener('click', function() {
        const tableBody = document.querySelector('#product-table tbody');
        const firstRow = tableBody.querySelector('tr');
        const newRow = firstRow.cloneNode(true);

        // Reset nilai input di baris baru
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);

        // Tambahkan tombol hapus di baris baru
        const deleteCell = newRow.querySelector('td:last-child');
        deleteCell.innerHTML = '<button type="button" class="btn remove-row-btn"><i class="fas fa-trash-alt"></i></button>';

        tableBody.appendChild(newRow);
    });

    // Event delegation untuk menghapus baris
    document.querySelector('#product-table').addEventListener('click', function(e) {
        const btn = e.target.closest('.remove-row-btn');
        if (btn) {
            const row = btn.closest('tr');
            row.remove();
        }
    });
</script>
<?= $this->endSection() ?>