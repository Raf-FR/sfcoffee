<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <?= $this->session->flashdata('pesan'); ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-success mb-0">Daftar Admin Pengelola</h5>
            <a href="<?= site_url('admin/users_tambah') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fas fa-user-plus me-2"></i> Tambah Admin
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($users)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data user.</td></tr>
                    <?php endif; ?>

                    <?php $no=1; foreach($users as $u): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?= $u->nama_lengkap ?></div>
                            <small class="text-muted">Administrator</small>
                        </td>
                        <td><span class="badge bg-white text-dark border px-3 py-2 shadow-sm"><?= $u->username ?></span></td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/users_edit/'.$u->id) ?>" class="btn btn-warning btn-sm text-white rounded-3 mx-1 shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if($u->id != $this->session->userdata('id_user')): ?>
                                <a href="<?= site_url('admin/users_hapus/'.$u->id) ?>" class="btn btn-danger btn-sm rounded-3 mx-1 shadow-sm" onclick="return confirm('Yakin hapus admin ini?')" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>