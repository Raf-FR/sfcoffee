<div class="container py-5" style="min-height: 80vh;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white text-center py-4">
                    <h3 class="fw-bold mb-0"><i class="fas fa-search me-2"></i> Cek Status Booking</h3>
                    <p class="mb-0 opacity-75">Masukkan Kode Booking Anda</p>
                </div>
                <div class="card-body p-5 bg-light">
                    
                    <form action="" method="POST" class="mb-4">
                        <div class="input-group input-group-lg">
                            <input type="text" name="kode_booking" class="form-control text-center fw-bold text-uppercase" placeholder="Contoh: BKG-1234" required value="<?= isset($kode_dicari) ? $kode_dicari : '' ?>">
                            <button class="btn btn-warning fw-bold px-4" type="submit">Cek!</button>
                        </div>
                    </form>

                    <?php if(isset($hasil) && $hasil): ?>
                        <div class="card border-0 shadow-sm rounded-3 mt-4 animate__animated animate__fadeInUp">
                            <div class="card-body text-center p-4">
                                
                                <?php if($hasil->status == 'pending'): ?>
                                    <i class="fas fa-clock fa-4x text-warning mb-3"></i>
                                    <h4 class="fw-bold text-dark">Menunggu Konfirmasi</h4>
                                    <p class="text-muted">Pesanan Anda sedang diperiksa oleh admin. Mohon tunggu sebentar.</p>
                                    <div class="alert alert-warning d-inline-block px-4 py-2 mt-2">
                                        Status: <strong>PENDING</strong>
                                    </div>

                                <?php elseif($hasil->status == 'konfirmasi'): ?>
                                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                    <h4 class="fw-bold text-success">Booking Diterima!</h4>
                                    <p class="text-muted">Silakan datang sesuai jadwal. Tunjukkan kode ini ke kasir.</p>
                                    <div class="alert alert-success d-inline-block px-4 py-2 mt-2">
                                        Status: <strong>DIKONFIRMASI</strong>
                                    </div>

                                <?php elseif($hasil->status == 'batal'): ?>
                                    <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                                    <h4 class="fw-bold text-danger">Booking Ditolak</h4>
                                    <p class="text-muted mb-3">Mohon maaf, reservasi Anda tidak dapat kami proses saat ini.</p>
                                    
                                    <?php if(!empty($hasil->alasan_tolak)): ?>
                                        <div class="alert alert-danger border-danger border-opacity-25 text-start shadow-sm rounded-3">
                                            <h6 class="fw-bold text-danger mb-1"><i class="fas fa-info-circle me-1"></i> Alasan Penolakan:</h6>
                                            <p class="mb-0 text-dark small"><?= $hasil->alasan_tolak ?></p>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-danger d-inline-block px-4 py-2">
                                            Status: <strong>DITOLAK</strong>
                                        </div>
                                    <?php endif; ?>

                                    <div class="mt-3">
                                        <a href="<?= site_url('booking') ?>" class="btn btn-outline-danger rounded-pill px-4 btn-sm">Buat Booking Baru</a>
                                    </div>

                                <?php else: ?>
                                    <i class="fas fa-flag-checkered fa-4x text-secondary mb-3"></i>
                                    <h4 class="fw-bold text-secondary">Selesai</h4>
                                    <p class="text-muted">Pesanan ini telah selesai.</p>
                                <?php endif; ?>

                                <hr class="my-4">

                                <div class="text-start px-2">
                                    <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Rincian Data</h6>
                                    <table class="table table-borderless table-sm mb-0">
                                        <tr><td class="text-muted">Kode</td> <td class="fw-bold text-end text-success"><?= $hasil->kode_booking ?></td></tr>
                                        <tr><td class="text-muted">Nama</td> <td class="fw-bold text-end"><?= $hasil->nama ?></td></tr>
                                        <tr><td class="text-muted">Tanggal</td> <td class="fw-bold text-end"><?= date('d M Y', strtotime($hasil->tanggal_booking)) ?></td></tr>
                                        <tr><td class="text-muted">Jam</td> <td class="fw-bold text-end"><?= date('H:i', strtotime($hasil->waktu_booking)) ?> WIB</td></tr>
                                        <tr><td class="text-muted">Jumlah</td> <td class="fw-bold text-end"><?= $hasil->jumlah_orang ?> Orang</td></tr>
                                        <?php if($hasil->total_transaksi > 0): ?>
                                        <tr><td class="text-muted">Pre-Order</td> <td class="fw-bold text-end text-success">Rp <?= number_format($hasil->total_transaksi, 0, ',', '.') ?></td></tr>
                                        <?php endif; ?>
                                    </table>
                                </div>
                            </div>
                        </div>

                    <?php elseif(isset($kode_dicari)): ?>
                        <div class="alert alert-danger text-center rounded-3 mt-4 shadow-sm">
                            <i class="fas fa-exclamation-circle me-2"></i> Kode Booking <b><?= $kode_dicari ?></b> tidak ditemukan.
                        </div>
                    <?php endif; ?>

                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="<?= site_url('home') ?>" class="text-decoration-none text-muted fw-bold small"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>