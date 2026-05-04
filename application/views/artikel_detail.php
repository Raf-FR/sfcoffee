<style>
    /* Detail Artikel Styles */
    .article-header-img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 25px;
    }
    .article-content {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    .meta-info {
        color: #777;
        font-size: 0.9rem;
        margin-bottom: 20px;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }
    .article-body {
        line-height: 1.8;
        font-size: 1.05rem;
        color: #444;
    }

    /* Sidebar (Sama dengan list) */
    .sidebar-widget {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        margin-bottom: 30px;
    }
    .widget-title {
        font-size: 1.1rem;
        font-weight: bold;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 10px;
        margin-bottom: 15px;
        color: var(--primary-color);
    }
    .recent-post-item {
        display: flex;
        margin-bottom: 15px;
        align-items: center;
    }
    .recent-post-img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 10px; }
    .recent-post-title a { text-decoration: none; color: #333; font-size: 0.9rem; font-weight: 600; }
</style>

<div class="bg-light py-3 mb-4 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none text-success">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('artikel') ?>" class="text-decoration-none text-success">Artikel</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= substr($detail->judul, 0, 20) ?>...</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        
        <div class="col-lg-8">
            <article class="article-content">
                <?php $img = $detail->gambar ? base_url('assets/img/'.$detail->gambar) : 'https://placehold.co/800x400/eee/333?text=Artikel'; ?>
                <img src="<?= $img ?>" class="article-header-img" alt="<?= $detail->judul ?>">
                
                <h1 class="fw-bold mb-3"><?= $detail->judul ?></h1>
                
                <div class="meta-info">
                    <span class="me-3"><i class="far fa-user me-1"></i> <?= $detail->nama_penulis ?></span>
                    <span class="me-3"><i class="far fa-calendar-alt me-1"></i> <?= date('d F Y', strtotime($detail->created_at)) ?></span>
                    <span><i class="far fa-folder me-1"></i> <?= $detail->nama_kategori ?></span>
                </div>

                <div class="article-body">
                    <?= nl2br($detail->konten) ?>
                </div>

                <div class="mt-5 pt-4 border-top">
                    <h5 class="fw-bold mb-3">Bagikan Artikel:</h5>
                    <a href="#" class="btn btn-outline-success btn-sm me-2"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    <a href="#" class="btn btn-outline-primary btn-sm me-2"><i class="fab fa-facebook"></i> Facebook</a>
                    <a href="#" class="btn btn-outline-info btn-sm"><i class="fab fa-twitter"></i> Twitter</a>
                </div>
            </article>
        </div>

        <div class="col-lg-4 mt-5 mt-lg-0">
            <div class="sidebar-widget">
                <h5 class="widget-title">Artikel Terbaru Lainnya</h5>
                <?php foreach($recent_posts as $recent): ?>
                <div class="recent-post-item">
                    <?php $thumb = $recent->gambar ? base_url('assets/img/'.$recent->gambar) : 'https://placehold.co/100x100/eee/333'; ?>
                    <img src="<?= $thumb ?>" class="recent-post-img" alt="<?= $recent->judul ?>">
                    <div class="recent-post-title">
                        <a href="<?= site_url('artikel/baca/'.$recent->slug) ?>"><?= $recent->judul ?></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="sidebar-widget text-center">
                <h5 class="widget-title">Promo Hari Ini</h5>
                <p class="small text-muted">Dapatkan penawaran menarik hanya di SF Coffee.</p>
                <a href="<?= site_url('promosi') ?>" class="btn btn-success w-100 rounded-pill">Lihat Promo</a>
            </div>
        </div>

    </div>
</div>