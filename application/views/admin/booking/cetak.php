<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Booking - <?= $booking->kode_booking ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; max-width: 400px; margin: 0 auto; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px dashed #333; padding-bottom: 15px; margin-bottom: 15px; }
        .logo { font-size: 20px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; }
        .info { font-size: 12px; margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table th { text-align: left; border-bottom: 1px solid #333; padding: 5px 0; }
        .table td { padding: 5px 0; }
        .total-row { border-top: 2px dashed #333; font-weight: bold; margin-top: 10px; padding-top: 10px; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <div class="logo">SF COFFEE</div>
        <small>Deles Indah, Kemalang, Klaten</small><br>
        <small>WA: 0812-3456-7890</small>
    </div>

    <div class="info">
        <div class="info-row"><span>Kode</span> <strong><?= $booking->kode_booking ?></strong></div>
        <div class="info-row"><span>Nama</span> <span><?= $booking->nama_pemesan ?></span></div>
        <div class="info-row"><span>Tanggal</span> <span><?= date('d/m/Y', strtotime($booking->tanggal_booking)) ?></span></div>
        <div class="info-row"><span>Jam</span> <span><?= date('H:i', strtotime($booking->waktu_booking)) ?></span></div>
        <div class="info-row"><span>Pax</span> <span><?= $booking->jumlah_orang ?> Org</span></div>
    </div>

    <?php if(!empty($items)): ?>
    <table class="table">
        <thead>
            <tr>
                <th width="50%">Menu</th>
                <th width="15%" style="text-align:center">Qty</th>
                <th width="35%" style="text-align:right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?= $item->nama_menu ?></td>
                <td style="text-align:center"><?= $item->jumlah ?></td>
                <td style="text-align:right"><?= number_format($item->subtotal, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center; font-style:italic;">- Tidak ada pesanan menu -</p>
    <?php endif; ?>

    <div class="total-row info-row">
        <span>TOTAL ESTIMASI</span>
        <span>Rp <?= number_format($booking->total_transaksi, 0, ',', '.') ?></span>
    </div>

    <div class="footer">
        <p>Terima Kasih atas Kunjungan Anda<br>Simpan struk ini sebagai bukti reservasi.</p>
        <small>Dicetak: <?= date('d/m/Y H:i:s') ?></small>
    </div>

</body>
</html>