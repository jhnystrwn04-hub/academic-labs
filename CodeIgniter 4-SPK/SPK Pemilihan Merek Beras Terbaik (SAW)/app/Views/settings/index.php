<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="list-group shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
                <a href="#" class="list-group-item list-group-item-action active font-weight-bold" style="background-color: #d97706; border-color: #d97706;">
                    <i class="fas fa-sliders-h fa-fw mr-2"></i> Umum
                </a>
                <a href="#" class="list-group-item list-group-item-action text-muted font-weight-bold">
                    <i class="fas fa-lock fa-fw mr-2"></i> Keamanan
                </a>
                <a href="#" class="list-group-item list-group-item-action text-muted font-weight-bold">
                    <i class="fas fa-bell fa-fw mr-2"></i> Notifikasi
                </a>
                <a href="#" class="list-group-item list-group-item-action text-muted font-weight-bold">
                    <i class="fas fa-database fa-fw mr-2"></i> Backup Data
                </a>
            </div>
        </div>

        <div class="col-md-9 mb-4">
            <div class="card border-0 shadow-sm rounded-12 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-cog text-warning mr-2" style="color: #d97706 !important;"></i> Pengaturan Umum Aplikasi</h5>
                    <p class="text-muted small mt-1 mb-0">Konfigurasi dasar sistem pendukung keputusan.</p>
                </div>
                <div class="card-body p-4">
                    
                    <form action="#" method="POST" onsubmit="event.preventDefault(); Swal.fire('Tersimpan!', 'Pengaturan berhasil diperbarui.', 'success');">
                        <h6 class="font-weight-bold text-dark mb-3 border-bottom pb-2">Informasi Sistem</h6>
                        
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label text-muted font-weight-bold">Nama Aplikasi</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="SPK Pemilihan Merek Beras Terbaik">
                                <small class="form-text text-muted">Nama ini akan ditampilkan pada header dan form login.</small>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label text-muted font-weight-bold">Metode SPK</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="Simple Additive Weighting (SAW)" disabled>
                            </div>
                        </div>

                        <h6 class="font-weight-bold text-dark mt-5 mb-3 border-bottom pb-2">Preferensi Tampilan</h6>
                        
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label text-muted font-weight-bold">Tema Warna</label>
                            <div class="col-sm-9">
                                <select class="form-control custom-select">
                                    <option value="amber" selected>Golden Paddy (Amber)</option>
                                    <option value="indigo">Indigo Blue</option>
                                    <option value="emerald">Emerald Green</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label text-muted font-weight-bold">Tampilkan Grafik di Dashboard</label>
                            <div class="col-sm-9 d-flex align-items-center">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="switchGrafik" checked>
                                    <label class="custom-control-label" for="switchGrafik">Aktif</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning font-weight-bold text-white shadow-sm px-4" style="background-color: #d97706; border-color: #d97706;">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
