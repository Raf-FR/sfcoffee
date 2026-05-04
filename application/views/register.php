<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SF Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary-green: #008b46; --light-green-bg: #e9f7ef; }
        body { background-color: #f4fdf4; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: sans-serif; }
        .login-card { width: 100%; max-width: 400px; background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        
        /* Header Register (Warna Hijau sama) */
        .login-header { background-color: var(--primary-green); padding: 30px 20px; text-align: center; color: white; }
        .login-body { padding: 40px 30px; }
        
        .form-control { border-left: none; padding: 10px; }
        .input-group-text { background-color: var(--light-green-bg); color: var(--primary-green); border-right: none; }
        
        .btn-register { background-color: var(--primary-green); color: white; font-weight: bold; padding: 12px; border-radius: 8px; width: 100%; border: none; }
        .btn-register:hover { background-color: #006b35; }
        
        .alert-custom { background-color: #ffe5e5; color: #d63031; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid #ffcccc; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-user-plus fa-3x mb-2"></i>
            <h3 class="fw-bold">Daftar Akun</h3>
            <p class="mb-0 opacity-75">Gabung Member SF Coffee</p>
        </div>
        
        <div class="login-body">
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert-custom">
                    <i class="fas fa-exclamation-triangle me-1"></i> <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('auth/process_register') ?>" method="POST">
                
                <div class="mb-3">
                    <label class="fw-bold mb-1 small text-muted">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap Anda" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold mb-1 small text-muted">Username Baru</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Buat Username" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="fw-bold mb-1 small text-muted">Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Buat Password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-register">
                    <i class="fas fa-paper-plane me-2"></i> Daftar Sekarang
                </button>

                <div class="text-center mt-4 small text-muted">
                    Sudah punya akun? <a href="<?= site_url('auth') ?>" class="text-success fw-bold text-decoration-none">Login di sini</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>