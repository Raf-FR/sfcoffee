<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'SF Coffee' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* --- CSS GLOBAL --- */
        :root {
            --primary-color: #2e5a1c; /* Hijau SF */
            --secondary-color: #8b5a2b; /* Coklat Kopi */
            --bg-color: #f9f7f2; 
            --text-color: #333;
            --white: #ffffff;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Open Sans', sans-serif;
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, h4, .navbar-brand { font-family: 'Merriweather', serif; }

        /* Navbar Styles */
        .navbar { background-color: var(--primary-color); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: bold; color: var(--white) !important; font-size: 1.5rem; }
        .nav-link { color: rgba(255,255,255,0.9) !important; transition: all 0.3s; }
        .nav-link:hover, .nav-link.active { color: #ffc107 !important; font-weight: bold; transform: translateY(-2px); }

        /* Footer Styles */
        footer {
            background-color: var(--primary-color); color: white;
            padding: 50px 0 20px; margin-top: auto;
        }
        footer a { color: #ddd; text-decoration: none; transition: color 0.3s; }
        footer a:hover { color: #ffc107; }

        /* Tombol Maps (Location) di Footer */
        .btn-map {
            border: 1px solid rgba(255,255,255,0.4);
            background: rgba(255,255,255,0.1);
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            margin-top: 15px;
        }
        .btn-map:hover {
            background: white; color: var(--primary-color);
            transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Tombol Logout Style */
        .btn-logout {
            background-color: #dc3545; color: white; border: none;
            transition: all 0.3s; font-size: 0.9rem;
        }
        .btn-logout:hover { background-color: #b02a37; transform: scale(1.05); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-mug-hot me-2 text-warning"></i> SF Coffee
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'home') ? 'active' : '' ?>" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'about') ? 'active' : '' ?>" href="<?= site_url('about') ?>">About Us</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'cek_booking') ? 'active' : '' ?>" href="<?= site_url('cek_booking') ?>">Cek Pesanan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'menu') ? 'active' : '' ?>" href="<?= site_url('menu') ?>">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'artikel') ? 'active' : '' ?>" href="<?= site_url('artikel') ?>">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'promosi') ? 'active' : '' ?>" href="<?= site_url('promosi') ?>">Promosi</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'kalkulator') ? 'active' : '' ?>" href="<?= site_url('kalkulator') ?>">
                            Cek Budget
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'faq') ? 'active' : '' ?>" href="<?= site_url('faq') ?>">FAQ</a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a href="<?= site_url('booking') ?>" class="btn btn-warning fw-bold text-dark px-4 rounded-pill btn-sm">Booking</a>
                    </li>

                    </ul>
            </div>
        </div>
    </nav>

    <?php $this->load->view($page); ?>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3 text-warning">SF Coffee</h5>
                    <p class="small mb-3 opacity-75">
                        <i class="fas fa-map-marker-alt me-2"></i> Deles Indah, Kemalang, Klaten, Jawa Tengah.
                        <br>Nikmati kopi terbaik dengan pemandangan Gunung Merapi yang memukau.
                    </p>
                    <a href="https://maps.google.com/?q=Deles+Indah+Klaten" target="_blank" class="btn-map">
                        <i class="fas fa-location-dot me-2"></i> Buka Google Maps
                    </a>
                </div>

                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Akses Cepat</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= site_url('menu') ?>"><i class="fas fa-angle-right me-2"></i>Daftar Menu</a></li>
                        <li class="mb-2"><a href="<?= site_url('kalkulator') ?>"><i class="fas fa-angle-right me-2"></i>Kalkulator Budget</a></li>
                        <li class="mb-2"><a href="<?= site_url('booking') ?>"><i class="fas fa-angle-right me-2"></i>Reservasi Tempat</a></li>
                        <li class="mb-2"><a href="<?= site_url('faq') ?>"><i class="fas fa-angle-right me-2"></i>Pusat Bantuan</a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Hubungi Kami</h5>
                    <p class="small opacity-75">
                        <i class="fab fa-whatsapp me-2"></i> +62 812-3456-7890<br>
                        <i class="far fa-envelope me-2"></i> info@sfcoffee.com
                    </p>
                    <div class="mt-3">
                        <a href="#" class="me-3 text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-3 text-white fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
            
            <hr class="border-secondary mt-4">
            
            <div class="text-center small opacity-50">
                © <?= date('Y') ?> SF Coffee System. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php $this->load->view('widget_asmr'); ?>

</body>
</html>