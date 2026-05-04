<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f9f7f2; font-family: sans-serif; }
        .promo-detail-container { max-width: 800px; margin: 0 auto; }
        
        .promo-img-full {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: contain;
            background-color: #333;
            border-radius: 10px 10px 0 0;
        }
        
        .card-detail {
            border: none; border-radius: 10px; overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .btn-back {
            background-color: #2e5a1c; color: white; border-radius: 20px;
            padding: 8px 20px; text-decoration: none; display: inline-block;
            margin-bottom: 20px;
        }
        .btn-back:hover { background-color: #1e3a12; color: white; }
    </style>
</head>
<body>

    <div class="container py-5">
        <a href="<?= site_url('promosi') ?>" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Promo
        </a>

        <div class="card card-detail promo-detail-container">
            <?php $img = $promo->gambar ? base_url('assets/img/'.$promo->gambar) : 'https://placehold.co/800x400/eee/333?text=DETAIL+PROMO'; ?>
            <img src="<?= $img ?>" class="promo-img-full" alt="<?= $promo->judul ?>">
            
            <div class="card-body p-5 text-center bg-white">
                <h2 class="fw-bold mb-3"><?= $promo->judul ?></h2>
                
                <p class="lead text-secondary mb-4">
                    <?= nl2br($promo->deskripsi) ?>
                </p>

                <hr class="my-4">

                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="alert alert-warning border-warning">
                            <i class="far fa-calendar-alt me-2"></i>
                            <strong>Periode Promo:</strong><br>
                            <?= date('d M Y', strtotime($promo->tanggal_mulai)) ?> s.d <?= date('d M Y', strtotime($promo->tanggal_selesai)) ?>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5 class="mb-3 fw-bold">Tertarik dengan promo ini?</h5>
                    <a href="<?= site_url('booking') ?>" class="btn btn-success btn-lg px-5 rounded-pill shadow">
                        Booking Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>