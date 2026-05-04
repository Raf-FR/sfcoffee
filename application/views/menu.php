<style>
    .menu-header { background-color: #1a4d2e; color: white; padding: 60px 0; text-align: center; margin-bottom: 40px; }
    .filter-btn { border: 1px solid #1a4d2e; color: #1a4d2e; background: transparent; margin: 5px; border-radius: 20px; padding: 8px 20px; font-weight: 600; transition: all 0.3s; }
    .filter-btn:hover, .filter-btn.active { background-color: #1a4d2e; color: white; }
    
    .card-menu { border: none; border-radius: 15px; overflow: hidden; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); height: 100%; transition: transform 0.3s; }
    .card-menu:hover { transform: translateY(-5px); }
    
    .menu-img-wrapper { position: relative; height: 200px; overflow: hidden; }
    .menu-img { width: 100%; height: 100%; object-fit: cover; }
    
    /* BADGE STATUS */
    .status-badge { position: absolute; top: 10px; left: 10px; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; color: white; z-index: 2; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    .status-tersedia { background-color: #198754; } /* Hijau */
    .status-habis { background-color: #dc3545; } /* Merah */
    
    .bestseller-badge { position: absolute; top: 10px; right: 10px; background-color: #ffc107; color: #000; padding: 5px 10px; border-radius: 50%; z-index: 2; }
    .menu-price { color: #ffc107; font-weight: bold; font-size: 1.2rem; }
    .cat-label { font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; }
</style>

<div class="menu-header">
    <div class="container">
        <h1 class="fw-bold">Daftar Menu Kami</h1>
        <p class="lead">Nikmati sajian autentik dengan bahan berkualitas terbaik.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="d-flex justify-content-center flex-wrap" id="menu-filters">
        <button class="btn filter-btn active" data-filter="all">Semua</button>
        <?php foreach($kategori as $kat): 
            $filter_class = strtolower(str_replace(' ', '-', $kat->nama_kategori)); 
        ?>
            <button class="btn filter-btn" data-filter="<?= $filter_class ?>"><?= $kat->nama_kategori ?></button>
        <?php endforeach; ?>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4" id="menu-container">
        <?php if(!empty($menu_items)): foreach($menu_items as $item): ?>
            
            <?php 
                // --- LOGIKA STATUS SUPER KUAT ---
                // 1. Bersihkan data dari database (kecilkan huruf, hapus spasi)
                $status_bersih = trim(strtolower($item->status));
                
                // 2. Cek apakah mengandung kata "habis"
                // Logika: Jika TIDAK 'habis', maka PASTI 'tersedia'
                if ($status_bersih == 'habis') {
                    $text_status = 'Habis';
                    $class_status = 'status-habis'; // Merah
                } else {
                    $text_status = 'Tersedia';
                    $class_status = 'status-tersedia'; // Hijau
                }
                
                $cat_class = strtolower(str_replace(' ', '-', $item->nama_kategori)); 
            ?>

            <div class="col-6 col-md-4 col-lg-3 menu-item <?= $cat_class ?>">
                <div class="card card-menu h-100">
                    <div class="menu-img-wrapper">
                        <span class="status-badge <?= $class_status ?>">
                            <?= $text_status ?>
                        </span>

                        <?php if($item->is_best_seller == 1): ?>
                            <span class="bestseller-badge" title="Best Seller"><i class="fas fa-crown"></i></span>
                        <?php endif; ?>

                        <?php 
                            $img_path = './assets/img/' . $item->gambar;
                            if ($item->gambar && file_exists($img_path)) {
                                $img_url = base_url('assets/img/'.$item->gambar);
                            } else {
                                $img_url = 'https://placehold.co/300x300?text=Menu';
                            }
                        ?>
                        <img src="<?= $img_url ?>" class="menu-img" alt="<?= $item->nama_menu ?>">
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted cat-label mb-1"><?= $item->nama_kategori ?></small>
                        <h5 class="card-title fw-bold text-dark mb-2"><?= $item->nama_menu ?></h5>
                        <p class="card-text small text-secondary flex-grow-1">
                            <?= word_limiter($item->deskripsi, 8) ?>
                        </p>
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="menu-price">Rp <?= number_format($item->harga, 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>
            </div>

        <?php endforeach; else: ?>
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">Belum ada data menu saat ini.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const menuItems = document.querySelectorAll('.menu-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filterValue = btn.getAttribute('data-filter');

                menuItems.forEach(item => {
                    if (filterValue === 'all' || item.classList.contains(filterValue)) {
                        item.style.display = 'block';
                        setTimeout(() => item.style.opacity = '1', 50);
                    } else {
                        item.style.display = 'none';
                        item.style.opacity = '0';
                    }
                });
            });
        });
    });
</script>