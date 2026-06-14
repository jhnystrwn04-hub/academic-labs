<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Toko Sepeda</h4>
    <?php if(session('role') == 'admin'): ?>
    <div>
        <a href="<?= base_url('Lokasi/laporan') ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="mdi mdi-printer"></i> Cetak</a>
        <a href="<?= base_url('Lokasi/exportPDF') ?>" class="btn btn-outline-danger btn-sm" target="_blank"><i class="mdi mdi-file-pdf"></i> PDF</a>
        <a href="<?= base_url('Lokasi/exportExcel') ?>" class="btn btn-outline-success btn-sm"><i class="mdi mdi-file-excel"></i> Excel</a>
    </div>
    <?php endif; ?>
</div>



<div class="table-responsive">
    <table id="table-lokasi" class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">Nama Toko</th>
                <th width="25%">Alamat</th>
                <th width="25%">Deskripsi</th>
                <th width="10%" class="text-center">Koordinat</th>
                <th width="10%" class="text-center">Foto</th>
                <th width="15%" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($lokasi as $row): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td style="white-space: normal; max-width: 150px;"><strong><?= $row['nama_lokasi'] ?></strong></td>
                <td style="white-space: normal; max-width: 200px;"><?= $row['alamat_lokasi'] ?></td>
                <td style="white-space: normal; max-width: 200px;"><?= $row['deskripsi'] ?></td>
                <td class="text-center"><small><?= $row['latitude'] ?><br><?= $row['longitude'] ?></small></td>
                <td class="text-center">
                    <img src="<?= base_url('foto/' . $row['foto_lokasi']) ?>" alt="Foto" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" onerror="this.src='<?= base_url('img/no-image.jpg') ?>'">
                </td>
                <td class="text-center">
                    <a href="<?= base_url('Lokasi/detail/' . $row['id_lokasi']) ?>" class="btn btn-info btn-sm mb-1 d-block text-white"><i class="mdi mdi-eye"></i> Detail</a>
                    <?php if(session('role') == 'admin'): ?>
                        <a href="<?= base_url('Lokasi/editLokasi/' . $row['id_lokasi']) ?>" class="btn btn-warning btn-sm mb-1 d-block"><i class="mdi mdi-pencil"></i> Edit</a>
                        <a href="<?= base_url('Lokasi/deleteLokasi/' . $row['id_lokasi']) ?>" class="btn btn-danger btn-sm d-block btn-hapus"><i class="mdi mdi-delete"></i> Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function() {
    $('#table-lokasi').DataTable({
        "language": {
            "search": "Cari Cepat:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });

    // Konfirmasi Hapus dengan SweetAlert
    $('.btn-hapus').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data toko ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });
});
</script>