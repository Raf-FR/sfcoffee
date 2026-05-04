<style>
    .page-header { background-color: var(--primary-color); color: white; padding: 60px 0; text-align: center; margin-bottom: 40px; }
    
    .article-card {
        border: none; border-radius: 12px; overflow: hidden;
        background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s; height: 100%;
    }
    .article-card:hover { transform: translateY(-5px); }
    .article-img { height: 200px; width: 100%; object-fit: cover; }
    .article-meta { font-size: 0.85rem; color: #888; }
    .btn-readmore { color: var(--secondary-color); font-weight: bold; text-decoration: none; }
    .btn-readmore:hover { color: var(--primary-color); text-decoration: underline; }

    /* Sidebar Styles */
    .sidebar-widget { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); margin-bottom: 30px; }
    .widget-title { font-size: 1.1rem; font-weight: bold; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; margin-bottom: 15px; color: var(--primary-color); }
    
    /* Style untuk Link Filter Kategori */
    .filter-cat-link {
        display: block; padding: 8px 0; color: #555; text-decoration: none;
        transition: all 0.2s; cursor: pointer;
    }
    .filter-cat-link:hover, .filter-cat-link.active {
        color: var(--secondary-color); font-weight: bold; padding-left: 5px;
    }
    .filter-cat-link i { margin-right: 10px; color: #ccc; }
    .filter-cat-link.active i { color: var(--secondary-color); }

    .recent-post-item { display: flex; margin-bottom: 15px; align-items: center; }
    .recent-post-img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 10px; }
    .recent-post-title { font-size: 0.9rem; font-weight: 600; line-height: 1.2; }
    .recent-post-title a { text-decoration: none; color: #333; }
    .recent-post-title a:hover { color: var(--secondary-color); }
    
    /* Animasi Fade In saat filter */
    .fade-in { animation: fadeIn 0.5s; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>

<div class="page-header">
    <div class="container">
        <h1 class="fw-bold">Blog & Artikel</h1>
        <p class="lead">Informasi menarik seputar kopi, kuliner, dan kegiatan kami.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        
        <div class="col-lg-8">
            <div class="row g-4" id="article-container">
                <?php if(!empty($artikel)): ?>
                    <?php foreach($artikel as $art): ?>
                    <?php $cat_slug = isset($art->slug_kategori) ? $art->slug_kategori : 'uncategorized'; ?>
                    
                    <div class="col-md-6 article-item <?= $cat_slug ?>">
                        <div class="article-card h-100 d-flex flex-column">
                            <?php $img = $art->gambar ? base_url('assets/img/'.$art->gambar) : 'https://placehold.co/400x250/eee/333?text=Artikel'; ?>
                            <img src="<?= $img ?>" class="article-img" alt="<?= $art->judul ?>">
                            
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="article-meta mb-2">
                                    <i class="far fa-calendar-alt me-1"></i> <?= date('d M Y', strtotime($art->created_at)) ?>
                                    <span class="mx-2">|</span>
                                    <i class="far fa-folder me-1"></i> <?= $art->nama_kategori ?>
                                </div>
                                <h5 class="fw-bold mb-2">
                                    <a href="<?= site_url('artikel/baca/'.$art->slug) ?>" class="text-decoration-none text-dark">
                                        <?= $art->judul ?>
                                    </a>
                                </h5>
                                <p class="text-secondary small flex-grow-1">
                                    <?= word_limiter(strip_tags($art->konten), 15) ?>
                                </p>
                                <div class="mt-auto">
                                    <a href="<?= site_url('artikel/baca/'.$art->slug) ?>" class="btn-readmore">
                                        Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-warning">Belum ada artikel yang dipublikasikan.</div>
                    </div>
                <?php endif; ?>
                
                <div class="col-12 text-center py-5 d-none" id="no-result-msg">
                    <p class="text-muted">Tidak ada artikel dalam kategori ini.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mt-5 mt-lg-0">
            
            <div class="sidebar-widget">
                <h5 class="widget-title">Kategori</h5>
                <ul class="list-unstyled mb-0" id="category-filters">
                    <li class="mb-1">
                        <a class="filter-cat-link active" data-filter="all">
                            <i class="fas fa-angle-right"></i> Semua Artikel
                        </a>
                    </li>
                    <?php foreach($kategori as $kat): ?>
                    <li class="mb-1">
                        <a class="filter-cat-link" data-filter="<?= $kat->slug ?>">
                            <i class="fas fa-angle-right"></i> <?= $kat->nama_kategori ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-widget">
                <h5 class="widget-title">Artikel Terbaru</h5>
                <?php foreach($recent_posts as $recent): ?>
                <div class="recent-post-item">
                    <?php $thumb = $recent->gambar ? base_url('assets/img/'.$recent->gambar) : 'https://placehold.co/100x100/eee/333'; ?>
                    <img src="<?= $thumb ?>" class="recent-post-img" alt="<?= $recent->judul ?>">
                    <div class="recent-post-title">
                        <a href="<?= site_url('artikel/baca/'.$recent->slug) ?>"><?= $recent->judul ?></a>
                        <small class="d-block text-muted mt-1" style="font-size: 0.75rem;">
                            <?= date('d M Y', strtotime($recent->created_at)) ?>
                        </small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterLinks = document.querySelectorAll('.filter-cat-link');
        const articles = document.querySelectorAll('.article-item');
        const noResultMsg = document.getElementById('no-result-msg');

        filterLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // Cegah link pindah halaman
                e.preventDefault(); 

                // 1. Atur class Active pada Sidebar
                filterLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                // 2. Ambil nilai filter
                const filterValue = this.getAttribute('data-filter');
                let hasVisibleArticle = false;

                // 3. Loop Artikel untuk Show/Hide
                articles.forEach(art => {
                    art.classList.remove('fade-in'); // Reset animasi
                    
                    if (filterValue === 'all' || art.classList.contains(filterValue)) {
                        art.style.display = 'block';
                        // Trigger reflow untuk animasi
                        void art.offsetWidth; 
                        art.classList.add('fade-in');
                        hasVisibleArticle = true;
                    } else {
                        art.style.display = 'none';
                    }
                });

                // 4. Tampilkan pesan jika kosong
                if (!hasVisibleArticle) {
                    noResultMsg.classList.remove('d-none');
                } else {
                    noResultMsg.classList.add('d-none');
                }
            });
        });
    });
</script>