<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin SF Coffee</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; overflow-x: hidden; }

        /* --- SIDEBAR --- */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #00a651 0%, #008b46 100%);
            color: #fff;
            transition: all 0.3s;
            position: fixed;
            z-index: 999;
        }
        
        #sidebar.active { margin-left: -260px; }

        .sidebar-header {
            padding: 30px 20px;
            background: rgba(0,0,0,0.1);
            text-align: center;
        }

        .components { padding: 20px 0; }

        .components a {
            padding: 15px 25px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: 0.3s;
            border-left: 5px solid transparent;
        }

        .components a:hover, .components a.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
            border-left-color: #ffc107; /* Aksen Kuning */
        }

        .components a i { width: 30px; text-align: center; margin-right: 10px; font-size: 1.1rem; }

        /* --- CONTENT & TOP NAVBAR --- */
        #content {
            width: 100%;
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s;
            display: flex; flex-direction: column;
        }
        #content.active { margin-left: 0; }

        .top-navbar {
            background: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 900;
        }

        .btn-toggle {
            background: #f8f9fa; border: none; padding: 8px 12px; border-radius: 8px; color: #00a651; cursor: pointer; transition: 0.2s;
        }
        .btn-toggle:hover { background: #e9ecef; }

        .admin-profile { display: flex; align-items: center; gap: 15px; }
        .admin-img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #00a651; }

        /* --- MAIN INNER CONTENT --- */
        .main-inner { padding: 30px; flex: 1; }
    </style>
</head>
<body>

<div class="d-flex">
    <nav id="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-mug-hot fa-3x mb-2 text-warning"></i>
            <h4 class="fw-bold m-0">SF Coffee</h4>
            <small style="opacity: 0.7;">Administrator Panel</small>
        </div>

        <div class="components">
            <small class="text-uppercase px-4 py-2" style="font-size: 0.7rem; opacity: 0.6; letter-spacing: 1px;">Menu Utama</small>
            
            <a href="<?= site_url('admin') ?>" class="<?= ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'index') ? 'active' : '' ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            
            <a href="<?= site_url('admin/menu') ?>" class="<?= ($this->uri->segment(2) == 'menu' || $this->uri->segment(2) == 'menu_tambah' || $this->uri->segment(2) == 'menu_edit') ? 'active' : '' ?>">
                <i class="fas fa-utensils"></i> Data Menu
            </a>
            
            <a href="<?= site_url('admin/kategori') ?>" class="<?= ($this->uri->segment(2) == 'kategori' || $this->uri->segment(2) == 'kategori_tambah' || $this->uri->segment(2) == 'kategori_edit') ? 'active' : '' ?>">
                <i class="fas fa-tags"></i> Data Kategori
            </a>

            <a href="<?= site_url('admin/artikel') ?>" class="<?= ($this->uri->segment(2) == 'artikel' || $this->uri->segment(2) == 'artikel_tambah' || $this->uri->segment(2) == 'artikel_edit') ? 'active' : '' ?>">
                <i class="fas fa-newspaper"></i> Kelola Artikel
            </a>

            <a href="<?= site_url('admin/promosi') ?>" class="<?= ($this->uri->segment(2) == 'promosi' || $this->uri->segment(2) == 'promosi_tambah' || $this->uri->segment(2) == 'promosi_edit') ? 'active' : '' ?>">
                <i class="fas fa-bullhorn"></i> Kelola Promosi
            </a>
            <a href="<?= site_url('admin/users') ?>" class="<?= ($this->uri->segment(2) == 'users' || $this->uri->segment(2) == 'users_tambah' || $this->uri->segment(2) == 'users_edit') ? 'active' : '' ?>">
                <i class="fas fa-users-cog"></i> Manajemen User
            </a>

            <a href="<?= site_url('admin/booking') ?>" class="<?= ($this->uri->segment(2) == 'booking') ? 'active' : '' ?>">
                <i class="fas fa-receipt"></i> Pesanan Masuk
            </a>

            <small class="text-uppercase px-4 py-2 mt-3 d-block" style="font-size: 0.7rem; opacity: 0.6; letter-spacing: 1px;">Lainnya</small>
            
            <a href="<?= base_url() ?>" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a>
            
            <div class="px-3 mt-4">
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-warning w-100 text-dark fw-bold rounded-pill shadow-sm" onclick="return confirm('Logout sekarang?')">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div id="content">
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button type="button" id="sidebarCollapse" class="btn-toggle shadow-sm">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                <h5 class="ms-3 mb-0 fw-bold text-secondary d-none d-md-block"><?= $title ?></h5>
            </div>

            <div class="admin-profile dropdown">
                <div class="text-end d-none d-md-block" style="line-height: 1.2;">
                    <span class="d-block fw-bold text-dark"><?= $this->session->userdata('nama'); ?></span>
                    <small class="text-muted" style="font-size: 0.75rem;">Admin</small>
                </div>
                <a href="#" role="button" data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name=<?= $this->session->userdata('nama'); ?>&background=00a651&color=fff" class="admin-img shadow-sm">
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-3">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= site_url('auth/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>

        <div class="main-inner">