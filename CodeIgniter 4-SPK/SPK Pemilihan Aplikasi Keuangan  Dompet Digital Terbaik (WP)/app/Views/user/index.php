<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Manajemen User</h3>
    <a href="<?= base_url('/user/tambah') ?>" class="btn btn-primer"><i class="fas fa-plus me-1"></i> Tambah User</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="tabelUser">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="15%">Role</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($u['nama']) ?>&background=eff6ff&color=3b82f6&bold=true" class="rounded-circle me-2 mr-2" width="32" height="32" alt="Avatar">
                                <div>
                                    <div class="font-weight-bold text-dark"><?= esc($u['nama']) ?></div>
                                    <?php if($u['id'] == session('user_id')): ?>
                                        <small class="text-success"><i class="fas fa-check-circle"></i> Anda</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td><?= esc($u['email']) ?></td>
                        <td>
                            <?php if($u['role'] == 'admin'): ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php elseif($u['role'] == 'operator'): ?>
                                <span class="badge bg-warning text-dark">Operator</span>
                            <?php else: ?>
                                <span class="badge bg-primary">User</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('/user/edit/' . $u['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="<?= $u['id'] ?>" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tabelUser').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' }
        });

        $('.btn-hapus').on('click', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data user yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= base_url('/user/hapus/') ?>' + id;
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>
