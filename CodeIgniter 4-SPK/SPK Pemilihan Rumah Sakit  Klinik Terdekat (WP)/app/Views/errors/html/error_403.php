<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 py-5" style="border-radius: 12px;">
                <div class="card-body">
                    <i class="fas fa-lock text-danger mb-4" style="font-size: 5rem; opacity: 0.8;"></i>
                    <h1 class="font-weight-bold text-dark" style="font-size: 3rem;">403</h1>
                    <h3 class="font-weight-bold text-dark mb-3">Akses Ditolak</h3>
                    <p class="text-muted mb-4">Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. Halaman ini hanya diperuntukkan bagi Administrator.</p>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-primer shadow-sm px-4" style="border-radius: 8px; background-color: #0ba360; color: white;">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
