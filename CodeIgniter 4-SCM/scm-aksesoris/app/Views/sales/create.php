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
    .btn-add-row-premium {
        border-radius: 40px;
        padding: 0.4rem 1.2rem;
        font-size: 0.75rem;
        background: #0f172a;
        color: white;
        border: none;
    }
    .btn-add-row-premium:hover {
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
        font-size: 0.7rem;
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
    .stock-info {
        font-size: 0.7rem;
        display: block;
        margin-top: 4px;
    }
    hr {
        margin: 1rem 0;
        border-color: #eef2f8;
    }
    .alert-premium-danger {
        border-radius: 20px;
        border-left: 5px solid #dc2626;
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<form action="<?= base_url('sales/store') ?>" method="post" id="form-sales">
    <?= csrf_field() ?>
    <div class="row">
        <!-- Kolom Kiri: Customer & Tanggal -->
        <div class="col-md-4 mb-4">
            <div class="premium-card h-100">
                <div class="card-header-premium">
                    <h6 class="fw-bold mb-0"><i class="fas fa-user me-2" style="color: #d4af37;"></i> Data Customer & Tanggal</h6>
                </div>
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-premium-danger alert-dismissible fade show mb-3" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="label-premium">Customer</label>
                        <select name="customer_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Customer --</option>
                            <?php foreach ($customers as $c) : ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="label-premium">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" class="form-control form-control-premium" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Produk -->
        <div class="col-md-8 mb-4">
            <div class="premium-card">
                <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="fw-bold mb-0"><i class="fas fa-boxes me-2" style="color: #d4af37;"></i> Detail Produk</h6>
                    <button type="button" class="btn btn-add-row-premium" id="add-row">
                        <i class="fas fa-plus me-1"></i> Tambah Baris
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-premium" id="sales-table">
                            <thead>
                                <tr>
                                    <th width="45%">Produk</th>
                                    <th width="20%">Qty</th>
                                    <th width="30%">Harga Jual Satuan</th>
                                    <th width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="item-row">
                                    <td>
                                        <select name="produk_id[]" class="form-select form-select-premium select-product" required>
                                            <option value="" data-stok="0">-- Pilih Produk --</option>
                                            <?php foreach ($products as $p) : ?>
                                                <option value="<?= $p['id'] ?>" 
                                                        data-stok="<?= $p['stok'] ?>" 
                                                        data-harga="<?= $p['harga_jual'] ?>">
                                                    <?= esc($p['nama_produk']) ?> (Stok: <?= $p['stok'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="stock-info text-muted"></small>
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]" class="form-control form-control-premium input-qty" min="1" value="1" required>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">Rp</span>
                                            <input type="number" name="harga[]" class="form-control form-control-premium input-harga" readonly required>
                                        </div>
                                    </td>
                                    <td class="text-center"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('sales') ?>" class="btn btn-outline-premium">Batal</a>
                        <button type="submit" class="btn btn-premium-primary px-4" id="btn-submit">
                            <i class="fas fa-save me-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.querySelector('#sales-table tbody');
        const btnAdd = document.getElementById('add-row');
        const submitBtn = document.getElementById('btn-submit');

        // Fungsi validasi semua stok
        function validateAllStock() {
            let isValid = true;
            const rows = tableBody.querySelectorAll('.item-row');
            
            rows.forEach(row => {
                const select = row.querySelector('.select-product');
                const qtyInput = row.querySelector('.input-qty');
                const stok = parseInt(select.options[select.selectedIndex]?.getAttribute('data-stok')) || 0;
                const qty = parseInt(qtyInput.value) || 0;

                if (select.value === "" || qty > stok || qty < 1) {
                    isValid = false;
                }
            });

            submitBtn.disabled = !isValid;
            return isValid;
        }

        // Update info stok dan harga per baris
        function updateRow(row) {
            const select = row.querySelector('.select-product');
            const qtyInput = row.querySelector('.input-qty');
            const hargaInput = row.querySelector('.input-harga');
            const info = row.querySelector('.stock-info');
            
            const option = select.options[select.selectedIndex];
            const stok = parseInt(option?.getAttribute('data-stok')) || 0;
            const harga = parseInt(option?.getAttribute('data-harga')) || 0;
            const qty = parseInt(qtyInput.value) || 0;

            // Update harga otomatis
            if (select.value !== "") {
                hargaInput.value = harga;
            } else {
                hargaInput.value = '';
            }

            // Tampilkan info stok
            if (select.value !== "") {
                info.innerText = `Tersedia: ${stok}`;
                info.classList.remove('text-danger');
                qtyInput.classList.remove('is-invalid');
                if (qty > stok) {
                    info.innerText = `Stok tidak cukup! (Maks: ${stok})`;
                    info.classList.add('text-danger');
                    qtyInput.classList.add('is-invalid');
                } else if (qty < 1) {
                    info.innerText = `Qty minimal 1`;
                    info.classList.add('text-danger');
                    qtyInput.classList.add('is-invalid');
                } else {
                    qtyInput.classList.remove('is-invalid');
                }
            } else {
                info.innerText = '';
                qtyInput.classList.add('is-invalid');
            }
        }

        // Tambah baris baru
        btnAdd.addEventListener('click', function() {
            const firstRow = tableBody.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);
            
            // Reset semua input
            newRow.querySelectorAll('input').forEach(i => i.value = '');
            newRow.querySelector('.input-qty').value = 1;
            newRow.querySelector('.select-product').selectedIndex = 0;
            newRow.querySelector('.stock-info').innerText = '';
            newRow.querySelector('.input-harga').value = '';
            
            // Tambah tombol hapus
            const deleteCell = newRow.querySelector('td:last-child');
            deleteCell.innerHTML = '<button type="button" class="btn remove-row-btn"><i class="fas fa-trash-alt"></i></button>';
            
            tableBody.appendChild(newRow);
            
            // Attach event listeners ke baris baru
            attachRowEvents(newRow);
            validateAllStock();
        });

        // Event delegation untuk perubahan
        function attachRowEvents(row) {
            const select = row.querySelector('.select-product');
            const qty = row.querySelector('.input-qty');
            
            if (select) {
                select.addEventListener('change', () => {
                    updateRow(row);
                    validateAllStock();
                });
            }
            if (qty) {
                qty.addEventListener('input', () => {
                    updateRow(row);
                    validateAllStock();
                });
            }
        }

        // Hapus baris
        tableBody.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-row-btn');
            if (btn) {
                const row = btn.closest('tr');
                row.remove();
                validateAllStock();
            }
        });

        // Inisialisasi event untuk baris yang sudah ada
        document.querySelectorAll('.item-row').forEach(row => attachRowEvents(row));
        
        // Validasi awal
        validateAllStock();
    });
</script>
<?= $this->endSection() ?>