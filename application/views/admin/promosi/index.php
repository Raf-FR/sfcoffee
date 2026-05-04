<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Promosi</h1>
    <?= $this->session->flashdata('pesan'); ?>
    
    <a href="<?= site_url('admin/promosi_tambah') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Promo
    </a>

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Daftar Promo</h6></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Banner</th>
                            <th>Info Promo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($promosi as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <img src="<?= base_url('assets/img/'.$p->gambar) ?>" width="100" class="img-thumbnail" onerror="this.src='https://placehold.co/100x100?text=No+Img'">
                            </td>
                            <td>
                                <strong><?= $p->judul ?></strong><br>
                                <small>Diskon: <?= $p->diskon_persen ?>%</small><br>
                                <small class="text-muted">Periode: <?= $p->tanggal_mulai ?> s/d <?= $p->tanggal_selesai ?></small>
                            </td>
                            <td>
                                <?php if($p->status == 'aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url('admin/promosi_edit/'.$p->id) ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= site_url('admin/promosi_hapus/'.$p->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus promo ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>