<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <?= $this->session->flashdata('pesan'); ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-success mb-0">Data Kategori Menu</h5>
            <a href="<?= site_url('admin/kategori_tambah') ?>" class="btn btn-warning text-white rounded-pill px-4 shadow-sm fw-bold">
                <i class="fas fa-plus me-2"></i> Tambah Kategori
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th>Nama Kategori</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($kategori)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                    <?php endif; ?>

                    <?php $no=1; foreach($kategori as $k): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark fs-6"><?= $k->nama_kategori ?></div>
                        </td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/kategori_edit/'.$k->id) ?>" class="btn btn-warning btn-sm text-white rounded-3 mx-1 shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= site_url('admin/kategori_hapus/'.$k->id) ?>" class="btn btn-danger btn-sm rounded-3 mx-1 shadow-sm" onclick="return confirm('Yakin hapus kategori ini?')" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>