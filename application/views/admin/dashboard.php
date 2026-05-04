<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #00a651 0%, #4caf50 100%); color: white;">
                <div>
                    <p class="mb-1 opacity-75 fw-bold text-uppercase" style="font-size: 0.7rem;">Total Menu</p>
                    <h3 class="fw-bold mb-0"><?= $total_menu ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 p-3 rounded-circle"><i class="fas fa-utensils fa-2x"></i></div>
            </div>
            <a href="<?= site_url('admin/menu') ?>" class="card-footer bg-white text-success border-0 text-center py-2 text-decoration-none fw-bold small">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #ffc107 0%, #ffca2c 100%); color: #333;">
                <div>
                    <p class="mb-1 opacity-75 fw-bold text-uppercase" style="font-size: 0.7rem;">Kategori</p>
                    <h3 class="fw-bold mb-0"><?= $total_kategori ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 p-3 rounded-circle"><i class="fas fa-tags fa-2x text-dark"></i></div>
            </div>
            <a href="<?= site_url('admin/kategori') ?>" class="card-footer bg-white text-dark border-0 text-center py-2 text-decoration-none fw-bold small">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #e74a3b 0%, #e02d1b 100%); color: white;">
                <div>
                    <p class="mb-1 opacity-75 fw-bold text-uppercase" style="font-size: 0.7rem;">Promo Aktif</p>
                    <h3 class="fw-bold mb-0"><?= isset($total_promosi) ? $total_promosi : 0 ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 p-3 rounded-circle"><i class="fas fa-bullhorn fa-2x"></i></div>
            </div>
            <a href="<?= site_url('admin/promosi') ?>" class="card-footer bg-white text-danger border-0 text-center py-2 text-decoration-none fw-bold small">Kelola Promo <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white;">
                <div>
                    <p class="mb-1 opacity-75 fw-bold text-uppercase" style="font-size: 0.7rem;">Admin</p>
                    <h3 class="fw-bold mb-0"><?= $total_user ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 p-3 rounded-circle"><i class="fas fa-user-shield fa-2x"></i></div>
            </div>
            <a href="<?= site_url('admin/users') ?>" class="card-footer bg-white text-primary border-0 text-center py-2 text-decoration-none fw-bold small">Kelola User <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded-circle me-4 d-none d-sm-block">
                    <i class="fas fa-smile-wink fa-3x text-success"></i>
                </div>
                <div>
                    <h4 class="fw-bold text-dark">Halo, <?= $this->session->userdata('nama_lengkap'); ?>! ☕</h4>
                    <p class="text-muted mb-3">Selamat datang di Panel Admin SF Coffee. Kelola promo terbaru Anda di sini.</p>
                    <a href="<?= site_url('admin/promosi/tambah') ?>" class="btn btn-danger rounded-pill px-4 shadow-sm me-2">
                        <i class="fas fa-plus me-2"></i> Buat Promo Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
            <h6 class="fw-bold text-dark mb-3">Status Server</h6>
            <div class="alert alert-light border mb-0 py-2 small text-muted">
                <i class="fas fa-clock me-1"></i> Login: <?= date('d M Y, H:i') ?>
            </div>
        </div>
    </div>
</div>