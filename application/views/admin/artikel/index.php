<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <?= $this->session->flashdata('pesan'); ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-success mb-0"><i class="fas fa-newspaper me-2"></i> Daftar Artikel</h5>
            <a href="<?= site_url('admin/artikel_tambah') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fas fa-plus me-2"></i> Tulis Artikel
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%">Cover</th>
                        <th>Judul & Penulis</th>
                        <th>Kategori</th>
                        <th class="text-center">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($artikel)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
                    <?php endif; ?>

                    <?php $no=1; foreach($artikel as $a): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td>
                            <?php 
                                $img_path = './assets/img/'.$a->gambar;
                                $img = ($a->gambar && file_exists($img_path)) ? base_url('assets/img/'.$a->gambar) : 'https://placehold.co/100x70?text=No+Img'; 
                            ?>
                            <img src="<?= $img ?>" width="70" height="50" class="rounded-2 object-fit-cover border">
                        </td>
                        <td>
                            <div class="fw-bold text-dark text-truncate" style="max-width: 300px;"><?= $a->judul ?></div>
                            <small class="text-muted"><i class="fas fa-user-edit me-1"></i> <?= $a->nama_penulis ?></small>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= $a->nama_kategori ?></span></td>
                        <td class="text-center">
                            <?php if($a->status == 'published'): ?>
                                <span class="badge bg-success rounded-pill px-3">Tayang</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark rounded-pill px-3">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/artikel_edit/'.$a->id) ?>" class="btn btn-warning btn-sm text-white rounded-circle shadow-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= site_url('admin/artikel_hapus/'.$a->id) ?>" class="btn btn-danger btn-sm rounded-circle shadow-sm mx-1" onclick="return confirm('Hapus artikel ini?')" title="Hapus">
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