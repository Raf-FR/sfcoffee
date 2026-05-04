<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('home') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= site_url('menu') ?>" class="text-decoration-none text-muted">Menu</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= $menu->nama_menu ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-6 bg-light d-flex align-items-center justify-content-center p-3">
                <?php 
                    $img_path = './assets/img/' . $menu->gambar;
                    $img_url = ($menu->gambar && file_exists($img_path)) ? base_url('assets/img/'.$menu->gambar) : 'https://placehold.co/600x600?text=No+Image'; 
                ?>
                <img src="<?= $img_url ?>" class="img-fluid rounded-3 shadow-sm object-fit-cover" style="max-height: 500px; width: 100%;" alt="<?= $menu->nama_menu ?>">
            </div>

            <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center bg-white">
                <div class="mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill mb-2">
                        <i class="fas fa-tag me-1"></i> <?= $menu->nama_kategori ?>
                    </span>
                    <?php if($menu->rekomendasi): ?>
                        <span class="badge bg-warning text-dark border px-3 py-2 rounded-pill ms-1 mb-2">
                            <i class="fas fa-star me-1"></i> <?= $menu->rekomendasi ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="fw-bold text-dark display-5 mb-3"><?= $menu->nama_menu ?></h1>
                
                <h2 class="text-success fw-bold mb-4">
                    Rp <?= number_format($menu->harga, 0, ',', '.') ?>
                </h2>

                <hr class="opacity-10 my-4">

                <h5 class="fw-bold text-secondary">Deskripsi</h5>
                <p class="text-muted lead mb-5" style="font-size: 1.1rem; line-height: 1.8;">
                    <?= $menu->deskripsi ? $menu->deskripsi : 'Nikmati hidangan spesial ini dengan cita rasa autentik dari SF Coffee.' ?>
                </p>

                <div class="d-flex gap-2 mt-auto">
                    <a href="<?= site_url('booking') ?>" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow w-100">
                        <i class="fas fa-utensils me-2"></i> Pesan Sekarang
                    </a>
                    <a href="<?= site_url('menu') ?>" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-bold">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>