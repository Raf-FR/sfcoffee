<style>
    .page-header { background-color: var(--primary-color); color: white; padding: 60px 0; text-align: center; margin-bottom: 40px; }
    .promo-poster-card { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); background: white; transition: transform 0.3s; height: 100%; display: flex; flex-direction: column; }
    .promo-poster-card:hover { transform: translateY(-5px); }
    .promo-img-wrapper { position: relative; width: 100%; height: 350px; overflow: hidden; }
    .promo-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    .promo-badge { position: absolute; top: 15px; right: 15px; background-color: #dc3545; color: white; padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; z-index: 2; }
    .promo-footer { padding: 15px; text-align: center; background: #fff; border-top: 1px solid #eee; }
</style>

<div class="page-header">
    <div class="container">
        <h1 class="fw-bold">Promo Spesial</h1>
        <p class="lead">Dapatkan penawaran terbaik dan hemat hari ini.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <?php if(!empty($promosi)): foreach($promosi as $p): ?>
        <div class="col-md-6 col-lg-4">
            <a href="<?= site_url('promosi/detail/'.$p->id) ?>" class="text-decoration-none text-dark">
                <div class="promo-poster-card">
                    <?php if($p->diskon_persen > 0): ?>
                        <div class="promo-badge"><i class="fas fa-percent"></i> <?= floor($p->diskon_persen) ?>% OFF</div>
                    <?php endif; ?>
                    <div class="promo-img-wrapper">
                        <?php $img = $p->gambar ? base_url('assets/img/'.$p->gambar) : 'https://placehold.co/400x500?text=PROMO'; ?>
                        <img src="<?= $img ?>" alt="<?= $p->judul ?>">
                    </div>
                    <div class="promo-footer">
                        <h5 class="fw-bold mb-1"><?= $p->judul ?></h5>
                        <small class="text-muted"><i class="far fa-clock me-1"></i> Berlaku s/d <?= date('d M Y', strtotime($p->tanggal_selesai)) ?></small>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; else: ?>
            <div class="col-12 text-center py-5 text-muted"><h3>Belum ada promo aktif saat ini.</h3></div>
        <?php endif; ?>
    </div>
</div>