<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <?= $this->session->flashdata('pesan'); ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-success mb-0">Daftar Menu Restoran</h5>
            <a href="<?= site_url('admin/menu_tambah') ?>" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                <i class="fas fa-plus me-2"></i> Tambah Menu Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%">Foto</th>
                        <th>Nama Menu & Deskripsi</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th class="text-center">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($menu)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data menu.</td></tr>
                    <?php endif; ?>

                    <?php $no=1; foreach($menu as $m): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td>
                            <?php 
                                $img_path = './assets/img/' . $m->gambar;
                                if ($m->gambar && file_exists($img_path)) {
                                    $img_url = base_url('assets/img/'.$m->gambar);
                                } else {
                                    $img_url = 'https://placehold.co/70x70?text=No+Img';
                                }
                            ?>
                            <img src="<?= $img_url ?>" width="70" height="70" class="rounded-3 object-fit-cover shadow-sm border">
                        </td>
                        <td>
                            <div class="fw-bold text-dark fs-6"><?= $m->nama_menu ?></div>
                            <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                <?= isset($m->deskripsi) ? $m->deskripsi : '-' ?>
                            </small>
                            
                            <?php if(!empty($m->rekomendasi)): ?>
                                <span class="badge bg-warning text-dark mt-1">
                                    <i class="fas fa-star text-white me-1"></i> <?= $m->rekomendasi ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                <?= isset($m->nama_kategori) ? $m->nama_kategori : 'Umum' ?>
                            </span>
                        </td>
                        <td class="fw-bold text-success">Rp <?= number_format($m->harga, 0, ',', '.') ?></td>
                        
                        <td class="text-center">
                            <?php if($m->status == 'tersedia'): ?> 
                                <span class="badge bg-success rounded-pill px-3">Tersedia</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill px-3">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/menu_edit/'.$m->id) ?>" class="btn btn-warning btn-sm text-white rounded-3 mx-1 shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= site_url('admin/menu_hapus/'.$m->id) ?>" class="btn btn-danger btn-sm rounded-3 mx-1 shadow-sm" onclick="return confirm('Yakin hapus menu ini? Data tidak bisa dikembalikan.')" title="Hapus">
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