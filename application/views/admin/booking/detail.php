<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Booking: <span class="text-primary"><?= $booking->kode_booking ?></span></h1>
        
        <div class="d-flex gap-2">
            <?php if($booking->status == 'konfirmasi' || $booking->status == 'selesai'): ?>
                <a href="<?= site_url('admin/booking_print/'.$booking->id) ?>" target="_blank" class="btn btn-secondary shadow-sm rounded-pill px-4">
                    <i class="fas fa-print me-2"></i> Cetak Nota
                </a>
            <?php endif; ?>
            
            <a href="<?= site_url('admin/booking') ?>" class="btn btn-outline-secondary shadow-sm rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white py-3 border-0"><h6 class="m-0 font-weight-bold text-primary">Data Pelanggan</h6></div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr><td class="text-muted">Nama</td><td class="fw-bold"><?= $booking->nama_pemesan ?></td></tr>
                        <tr><td class="text-muted">WA</td><td><?= $booking->telepon ?></td></tr>
                        <tr><td class="text-muted">Tgl</td><td class="fw-bold"><?= date('d M Y', strtotime($booking->tanggal_booking)) ?></td></tr>
                        <tr><td class="text-muted">Jam</td><td class="fw-bold"><?= date('H:i', strtotime($booking->waktu_booking)) ?></td></tr>
                        <tr><td class="text-muted">Status</td><td><span class="badge bg-secondary"><?= strtoupper($booking->status) ?></span></td></tr>
                        
                        <?php if($booking->status == 'batal' && !empty($booking->alasan_tolak)): ?>
                        <tr>
                            <td colspan="2" class="pt-3">
                                <div class="alert alert-danger p-2 mb-0 small">
                                    <strong>Alasan Ditolak:</strong><br>
                                    <?= $booking->alasan_tolak ?>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-success">Menu Dipesan</h6>
                    <span class="badge bg-light text-dark border">Total: Rp <?= number_format($booking->total_transaksi, 0, ',', '.') ?></span>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-4">
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td><?= $item->nama_menu ?></td>
                            <td class="text-center"><?= $item->jumlah ?>x</td>
                            <td class="text-end">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($items)): ?>
                            <tr><td colspan="3" class="text-center text-muted">Tidak ada pesanan makanan.</td></tr>
                        <?php endif; ?>
                    </table>

                    <?php if($booking->status == 'pending'): ?>
                    <div class="d-flex gap-2">
                        <a href="<?= site_url('admin/booking_status/'.$booking->id.'/konfirmasi') ?>" class="btn btn-success flex-fill py-2 fw-bold" onclick="return confirm('Terima booking ini?')">
                            <i class="fas fa-check-circle me-2"></i> Terima
                        </a>
                        <button type="button" class="btn btn-danger flex-fill py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTolakDetail">
                            <i class="fas fa-times-circle me-2"></i> Tolak
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTolakDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Tolak Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('admin/booking_tolak') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_booking" value="<?= $booking->id ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alasan Penolakan</label>
                        <textarea name="alasan_tolak" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>