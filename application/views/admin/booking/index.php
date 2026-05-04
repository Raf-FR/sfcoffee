<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <?= $this->session->flashdata('pesan'); ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-success mb-0">
                <i class="fas fa-receipt me-2"></i> Daftar Pesanan Masuk
            </h5>
            <span class="badge bg-light text-dark border p-2">Total Data: <?= count($booking) ?></span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th>Kode & Nama Pemesan</th>
                        <th>Jadwal Booking</th>
                        <th class="text-center">Status</th>
                        <th width="30%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($booking as $b): ?>
                    <?php
                        $no_hp = $b->no_hp; if(substr($no_hp, 0, 1) == '0'){ $no_hp = '62'.substr($no_hp, 1); }
                        $link_wa = "https://wa.me/{$no_hp}";
                    ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td>
                            <div class="badge bg-success bg-opacity-10 text-success mb-1"><?= $b->kode_booking ?></div>
                            <div class="fw-bold text-dark"><?= $b->nama_pemesan ?></div>
                            <small class="text-muted"><i class="fas fa-phone me-1"></i> <?= $b->no_hp ?></small>
                        </td>
                        <td>
                            <div class="fw-bold"><?= date('d M Y', strtotime($b->tanggal_booking)) ?></div>
                            <small class="text-muted"><?= date('H:i', strtotime($b->waktu_booking)) ?> WIB</small>
                        </td>
                        <td class="text-center">
                            <?php if($b->status == 'pending'): ?>
                                <span class="badge bg-warning text-dark rounded-pill px-3">Pending</span>
                            <?php elseif($b->status == 'konfirmasi'): ?>
                                <span class="badge bg-success rounded-pill px-3">Diterima</span>
                            <?php elseif($b->status == 'batal'): ?>
                                <span class="badge bg-danger rounded-pill px-3">Ditolak</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill px-3">Selesai</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="<?= site_url('admin/booking_detail/'.$b->id) ?>" class="btn btn-info btn-sm text-white" title="Lihat Detail"><i class="fas fa-eye"></i></a>

                                <?php if($b->status == 'pending'): ?>
                                    <a href="<?= site_url('admin/booking_status/'.$b->id.'/konfirmasi') ?>" class="btn btn-success btn-sm" title="Terima" onclick="return confirm('Terima booking ini?')"><i class="fas fa-check"></i></a>
                                    
                                    <button type="button" class="btn btn-danger btn-sm btn-tolak" data-bs-toggle="modal" data-bs-target="#modalTolak" data-id="<?= $b->id ?>" title="Tolak">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>

                                <?php if($b->status == 'konfirmasi' || $b->status == 'selesai'): ?>
                                    <a href="<?= site_url('admin/booking_print/'.$b->id) ?>" target="_blank" class="btn btn-secondary btn-sm" title="Cetak Nota">
                                        <i class="fas fa-print"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <a href="<?= $link_wa ?>" target="_blank" class="btn btn-success btn-sm px-3"><i class="fab fa-whatsapp"></i></a>
                                <a href="<?= site_url('admin/booking_hapus/'.$b->id) ?>" class="btn btn-outline-secondary btn-sm" onclick="return confirm('Hapus data?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> Tolak Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('admin/booking_tolak') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_booking" id="idBookingTolak">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alasan Penolakan</label>
                        <textarea name="alasan_tolak" class="form-control" rows="3" required placeholder="Contoh: Maaf, meja penuh pada jam tersebut."></textarea>
                        <small class="text-muted">Alasan ini akan muncul saat customer mengecek status.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tolakButtons = document.querySelectorAll('.btn-tolak');
        tolakButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = this.getAttribute('data-id');
                document.getElementById('idBookingTolak').value = id;
            });
        });
    });
</script>