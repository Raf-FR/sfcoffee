<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
    /* === GLOBAL STYLES === */
    body { font-family: 'Poppins', sans-serif; }
    :root { --gold-accent: #d4af37; /* Warna emas untuk aksen mewah */ }

    /* === NEW PREMIUM HERO SECTION === */
    .new-hero-section {
        position: relative;
        /* Menggunakan 100vh agar tinggi banner memenuhi satu layar penuh perangkat */
        height: 100vh; 
        min-height: 700px;
        display: flex;
        align-items: center;
        overflow: hidden;
        background-color: #111;
    }

    /* Background Image dengan Efek PARALLAX */
    .new-hero-bg {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        /* GANTI URL INI dengan gambar baru Anda nanti jika sudah ada */
        background-image: url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1920&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        /* Efek Parallax (gambar diam saat discroll) - Nonaktifkan di HP jika berat */
        background-attachment: fixed;
        z-index: 1;
        transform: scale(1.1); /* Sedikit zoom agar tidak ada celah putih saat parallax */
    }

    /* Overlay Gradient Gelap agar Teks Terbaca Jelas */
    .new-hero-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to right, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.6) 50%, rgba(0,0,0,0.2) 100%);
        z-index: 2;
    }

    /* Konten Teks */
    .new-hero-content {
        position: relative;
        z-index: 3;
        color: white;
        max-width: 700px; /* Membatasi lebar teks agar rapi */
        padding-left: 5%; /* Memberi jarak dari kiri */
        animation: fadeUp 1.5s ease-out;
    }

    /* Tipografi Judul yang Mewah */
    .hero-eyebrow {
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: var(--gold-accent);
        font-weight: 500;
        margin-bottom: 1rem;
        display: block;
    }
    
    .hero-big-title {
        font-family: 'Playfair Display', serif;
        font-size: 4.5rem; /* Ukuran font sangat besar */
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    }

    .hero-description {
        font-size: 1.2rem;
        font-weight: 300;
        line-height: 1.7;
        margin-bottom: 3rem;
        opacity: 0.9;
        border-left: 3px solid var(--gold-accent); /* Garis aksen di samping teks */
        padding-left: 20px;
    }

    /* Tombol Aksi Baru dengan Efek Glow */
    .btn-glow {
        padding: 15px 40px;
        background-color: var(--gold-accent);
        color: #111;
        font-weight: 700;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.4s ease;
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.4); /* Efek cahaya */
    }
    .btn-glow:hover {
        background-color: white;
        color: #111;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
    }

    /* Animasi Masuk */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsif untuk HP */
    @media (max-width: 768px) {
        .hero-big-title { font-size: 3rem; }
        .new-hero-bg { background-attachment: scroll; /* Matikan parallax di HP */ }
        .new-hero-content { padding: 2rem; text-align: center; }
        .hero-description { border-left: none; padding-left: 0; }
        .new-hero-overlay { background: linear-gradient(to bottom, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.8) 100%); }
        .d-flex-buttons { justify-content: center; }
    }

    /* --- STYLE SEKSI LAINNYA (TETAP DIPERTAHANKAN) --- */
    .category-card { text-align: center; padding: 25px 15px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: all 0.3s; cursor: pointer; height: 100%; border: 1px solid #eee; }
    .category-card:hover { transform: translateY(-5px); border-color: var(--primary-color); }
    .category-icon { font-size: 32px; color: var(--secondary-color); margin-bottom: 15px; }
    .menu-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: transform 0.3s; height: 100%; border: none; position: relative; }
    .menu-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .menu-img { height: 200px; width: 100%; object-fit: cover; }
    .menu-price { color: var(--secondary-color); font-weight: bold; font-size: 1.1rem; }
    .cta-kalkulator { background: linear-gradient(135deg, #1e3a12 0%, #2e5a1c 100%); border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 10px 30px rgba(46, 90, 28, 0.3); }
    .card-article { border: none; border-radius: 15px; overflow: hidden; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); height: 100%; }
    .card-article img { height: 180px; width: 100%; object-fit: cover; }
    .promo-card { transition: all 0.3s; border: 1px solid #eee; }
    .promo-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important; border-color: transparent; }
</style>

<section class="new-hero-section">
    <div class="new-hero-bg"></div>
    <div class="new-hero-overlay"></div>
    
    <div class="container">
        <div class="new-hero-content">
            <span class="hero-eyebrow">Selamat Datang</span>
            
            <h1 class="hero-big-title">
                <?= isset($info->nama_cafe) ? $info->nama_cafe : 'SF Coffee' ?>
                <br>
                
            </h1>
            
            <p class="hero-description">
                <?= isset($info->deskripsi) ? $info->deskripsi : 'Sebuah destinasi di mana cita rasa kopi otentik Indonesia bertemu dengan suasana yang menenangkan. Tempat sempurna untuk melarikan diri sejenak dan menikmati setiap tegukan.' ?>
            </p>
            
            <div class="d-flex gap-3 d-flex-buttons">
                <a href="<?= site_url('menu') ?>" class="btn-glow">
                    Jelajahi Menu <i class="fas fa-arrow-right ms-2"></i>
                </a>
                
            </div>
        </div>
    </div>
</section>

<?php if(!empty($promosi)): ?>
<section class="container my-5 pt-5">
    <div class="text-center mb-5">
        <h3 class="fw-bold" style="color: var(--primary-color);">Promo Spesial Hari Ini</h3>
        <div style="width: 60px; height: 3px; background: var(--secondary-color); margin: 10px auto;"></div>
        <p class="text-muted">Jangan lewatkan penawaran menarik khusus untukmu!</p>
    </div>

    <div class="row g-4 justify-content-center">
        <?php foreach($promosi as $p): ?>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden promo-card position-relative">
                
                <?php 
                    $img_path = './assets/img/' . $p->gambar;
                    $img_url = ($p->gambar && file_exists($img_path)) ? base_url('assets/img/'.$p->gambar) : 'https://placehold.co/600x350?text=Promo'; 
                ?>
                <img src="<?= $img_url ?>" class="card-img-top object-fit-cover" style="height: 220px;" alt="<?= $p->judul ?>">
                
                <?php if($p->diskon_persen > 0): ?>
                <div class="position-absolute top-0 end-0 m-3">
                    <span class="badge bg-danger rounded-pill py-2 px-3 shadow fw-bold">
                        Diskon <?= number_format($p->diskon_persen, 0) ?>%
                    </span>
                </div>
                <?php endif; ?>

                <div class="card-body p-4 text-center">
                    <h5 class="card-title fw-bold text-dark mb-2"><?= $p->judul ?></h5>
                    <p class="card-text text-muted small mb-3">
                        <?= substr($p->deskripsi, 0, 90) ?>...
                    </p>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-auto">
                        <small class="text-secondary">
                            <i class="far fa-clock me-1"></i> Hingga <?= date('d M Y', strtotime($p->tanggal_selesai)) ?>
                        </small>
                        <a href="<?= site_url('promosi') ?>" class="btn btn-sm btn-outline-success rounded-pill px-4">Detail</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-4">
        <a href="<?= site_url('promosi') ?>" class="text-decoration-none fw-bold text-success">
            Lihat Semua Promo <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
</section>
<?php endif; ?>

<section class="container my-5">
    <div class="row align-items-center">
        <div class="col-lg-5 mb-4 mb-lg-0">
            <h2 class="fw-bold mb-3" style="color: var(--primary-color);">Jendela Deles Indah</h2>
            <p class="text-muted">
                Pantau kondisi terkini di kawasan Deles Indah langsung dari sini. 
                Jika cuaca cerah, Anda bisa melihat gagahnya Gunung Merapi. Jika hujan, nikmati syahdunya suasana kabut.
            </p>
            <ul class="list-unstyled mt-4">
                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Real-time:</strong> Data cuaca langsung dari satelit.</li>
                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Sejuk:</strong> Cek suhu sebelum berangkat.</li>
            </ul>
            <a href="<?= site_url('booking') ?>" class="btn btn-outline-success rounded-pill mt-3 px-4">
                Reservasi Sekarang
            </a>
        </div>
        <div class="col-lg-7">
            <?php $this->load->view('widget_cuaca'); ?>
        </div>
    </div>
</section>

<section class="container my-5">
    <div class="text-center mb-5">
        <h3 class="fw-bold" style="color: var(--primary-color);">Kategori Pilihan</h3>
        <div style="width: 60px; height: 3px; background: var(--secondary-color); margin: 10px auto;"></div>
    </div>
    <div class="row justify-content-center">
        <?php if(!empty($kategori)): foreach($kategori as $kat): ?>
        <div class="col-6 col-md-4 col-lg-2 mb-4">
            <?php $slug_link = url_title($kat->nama_kategori, 'dash', TRUE); ?>
            <a href="<?= site_url('menu/kategori/'.$slug_link) ?>" class="text-decoration-none text-dark">
                <div class="category-card">
                    <i class="<?= $kat->icon ? $kat->icon : 'fas fa-utensils' ?> category-icon"></i>
                    <div class="fw-bold small"><?= $kat->nama_kategori ?></div>
                </div>
            </a>
        </div>
        <?php endforeach; endif; ?>
    </div>
</section>

<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold" style="color: var(--primary-color);">Menu Terfavorit <i class="fas fa-heart text-danger"></i></h3>
            <div style="width: 50px; height: 3px; background: var(--secondary-color);"></div>
        </div>
        <a href="<?= site_url('menu') ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    
    <div class="row">
        <?php if(!empty($rekomendasi)): foreach($rekomendasi as $menu): ?>
        <div class="col-6 col-md-3 mb-4">
            <a href="<?= site_url('menu/detail/'.$menu->id) ?>" class="text-decoration-none text-dark">
                <div class="menu-card">
                    
                    <div class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 rounded-bottom-start fw-bold shadow-sm" style="z-index: 2; font-size: 0.75rem;">
                        <i class="fas fa-crown"></i> Best Seller
                    </div>

                    <?php $img_menu = $menu->gambar ? base_url('assets/img/'.$menu->gambar) : 'https://placehold.co/300x200?text=Menu'; ?>
                    <img src="<?= $img_menu ?>" class="menu-img" alt="<?= $menu->nama_menu ?>">
                    
                    <div class="p-3 d-flex flex-column h-100">
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem;"><?= isset($menu->nama_kategori) ? $menu->nama_kategori : 'Menu' ?></small>
                        <h6 class="fw-bold mb-1 text-truncate"><?= $menu->nama_menu ?></h6>
                        <div class="mt-auto pt-2 menu-price">Rp <?= number_format($menu->harga, 0, ',', '.') ?></div>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; else: ?>
            <div class="col-12 text-center text-muted">Belum ada menu favorit yang dipilih admin.</div>
        <?php endif; ?>
    </div>
</section>

<section class="container my-5">
    <div class="cta-kalkulator text-white">
        <div class="card-body p-5 position-relative">
            <i class="fas fa-wallet position-absolute top-0 end-0 opacity-25" style="font-size: 12rem; margin-right: -30px; margin-top: -30px; transform: rotate(-15deg);"></i>
            
            <div class="row align-items-center position-relative" style="z-index: 2;">
                <div class="col-md-7">
                    <h2 class="fw-bold mb-3">Bingung Mau Jajan Apa? 🤔</h2>
                    <p class="lead mb-4 opacity-90">Gunakan <strong>Kalkulator Pas di Kantong</strong>! Masukkan budgetmu, kami racikkan paket menu terbaik buat kamu, pacar, atau keluarga.</p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-white text-success px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> Paket Jomblo</span>
                        <span class="badge bg-white text-success px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> Paket Bucin</span>
                        <span class="badge bg-white text-success px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> Paket Keluarga</span>
                    </div>
                </div>
                <div class="col-md-5 text-md-end mt-4 mt-md-0">
                    <a href="<?= site_url('kalkulator') ?>" class="btn btn-warning fw-bold text-dark px-5 py-3 rounded-pill shadow-lg hover-scale">
                        <i class="fas fa-calculator me-2"></i> Coba Kalkulator
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container my-5 pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: var(--primary-color);">Berita & Artikel</h3>
        <a href="<?= site_url('artikel') ?>" class="text-decoration-none text-success">Lihat Semua</a>
    </div>
    <div class="row">
        <?php if(!empty($artikel)): foreach($artikel as $art): ?>
        <div class="col-md-4 mb-4">
            <div class="card card-article">
                <?php $img_art = $art->gambar ? base_url('assets/img/'.$art->gambar) : 'https://placehold.co/400x250?text=Artikel'; ?>
                <img src="<?= $img_art ?>" class="card-img-top" alt="<?= $art->judul ?>">
                <div class="card-body">
                    <h5 class="card-title h6 text-truncate fw-bold"><?= $art->judul ?></h5>
                    <p class="card-text small text-muted text-truncate"><?= strip_tags($art->konten) ?></p>
                    <a href="<?= site_url('artikel/baca/'.$art->slug) ?>" class="stretched-link"></a>
                </div>
            </div>
        </div>
        <?php endforeach; endif; ?>
    </div>
</section>