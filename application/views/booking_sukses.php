<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil - SF Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .ticket-card { border-top: 5px solid #198754; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card ticket-card shadow-lg rounded-4 text-center p-5">
                <div class="mb-3 text-success">
                    <i class="fas fa-check-circle fa-5x"></i>
                </div>
                
                <h2 class="fw-bold text-dark mb-2">Reservasi Berhasil!</h2>
                <p class="text-muted">Data pemesanan Anda telah kami terima.</p>
                
                <div class="alert alert-warning border-0 shadow-sm rounded-3 my-4 text-start">
                    <div class="d-flex">
                        <div class="me-3 display-6"><i class="fas fa-camera"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">PENTING:</h6>
                            <small>Silakan simpan informasi booking ini <b>(Screenshot Layar)</b>. Kode Booking diperlukan untuk mengecek status pesanan Anda nanti.</small>
                        </div>
                    </div>
                </div>

                <div class="bg-success bg-opacity-10 p-4 rounded-4 mb-4 border border-success border-opacity-25">
                    <small class="text-uppercase fw-bold text-success ls-2">Kode Booking Anda</small>
                    <h1 class="display-4 fw-bold mb-0 text-success letter-spacing-2 mt-2"><?= $booking->kode_booking ?></h1>
                </div>

                <div class="text-center mb-4">
                    <p class="text-muted small mb-2 fw-bold">Scan QR Code untuk Cek Status:</p>
                    <?php 
                        // 1. Buat URL Target (Link yang akan dibuka saat scan)
                        // Fungsi site_url otomatis menyesuaikan dengan base_url config Anda
                        $target_url = site_url('cek_booking?kode=' . $booking->kode_booking);
                        
                        // 2. Generate QR Code via API (QuickChart.io - Gratis, Cepat, Stabil)
                        // Kita encode URL target agar aman saat dikirim ke API
                        $qr_url = "https://quickchart.io/qr?text=" . urlencode($target_url) . "&size=300&margin=1&ecLevel=H&dark=1a4d2e";
                    ?>
                    <img src="<?= $qr_url ?>" alt="QR Code Booking" class="img-fluid border p-2 rounded bg-white shadow-sm" style="width: 150px; height: 150px;">
                    <br>
                    <small class="text-muted fst-italic" style="font-size: 0.75rem;">Arahkan kamera HP Anda ke sini</small>
                </div>
                <div class="card bg-light border-0 rounded-3 p-4 text-start">
                    <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="fas fa-list me-2"></i> Rincian Pesanan</h6>
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted" width="30%">Nama</td>
                            <td class="fw-bold text-end"><?= $booking->nama ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal</td>
                            <td class="fw-bold text-end"><?= date('d M Y', strtotime($booking->tanggal_booking)) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jam</td>
                            <td class="fw-bold text-end"><?= date('H:i', strtotime($booking->waktu_booking)) ?> WIB</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jumlah</td>
                            <td class="fw-bold text-end"><?= $booking->jumlah_orang ?> Orang</td>
                        </tr>
                        <?php if(!empty($booking->catatan)): ?>
                        <tr>
                            <td class="text-muted" colspan="2">
                                <span class="d-block mb-1">Catatan:</span>
                                <span class="fw-bold fst-italic text-dark">"<?= $booking->catatan ?>"</span>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <a href="<?= site_url('cek_booking') ?>" class="btn btn-outline-success fw-bold py-2">Cek Status Booking</a>
                    <a href="<?= site_url('home') ?>" class="btn btn-link text-muted text-decoration-none">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        // Alert browser standar
        alert("Booking Berhasil! Silakan simpan kode booking atau QR Code Anda.");
    }
</script>

</body>
</html>