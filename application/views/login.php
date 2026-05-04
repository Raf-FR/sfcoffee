<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SF Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            overflow: hidden;
            background: #0f2027; /* Fallback color */
            /* Background Gambar Alam Gelap */
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1518098268026-4e187743369b?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* --- EFEK HUJAN (CSS Animation) --- */
        .rain-container {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        .drop {
            position: absolute;
            bottom: 100%;
            width: 1px;
            height: 60px;
            pointer-events: none;
            background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,0.4));
            animation: fall linear infinite;
        }

        @keyframes fall {
            to { transform: translateY(120vh); }
        }

        /* --- KARTU LOGIN (Glassmorphism) --- */
        .login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.1); /* Transparan */
            backdrop-filter: blur(15px); /* Efek Blur Kaca */
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            text-align: center;
            color: white;
            animation: slideUp 0.8s ease forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-header i {
            font-size: 3.5rem;
            color: #00c853; /* Hijau Terang */
            text-shadow: 0 0 15px rgba(0, 200, 83, 0.5);
            margin-bottom: 10px;
        }
        
        .login-header h3 {
            font-weight: 600;
            letter-spacing: 1px;
        }

        .form-label {
            color: rgba(255,255,255,0.9);
            font-size: 0.9rem;
            text-align: left;
            display: block;
            margin-bottom: 5px;
        }

        .input-group-text {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
        }

        .form-control {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            padding: 12px;
        }
        
        .form-control::placeholder { color: rgba(255,255,255,0.5); }
        .form-control:focus {
            background: rgba(255,255,255,0.2);
            box-shadow: none;
            color: white;
        }

        .btn-login {
            background: linear-gradient(45deg, #008b46, #00c853);
            border: none;
            padding: 12px;
            border-radius: 50px;
            width: 100%;
            color: white;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 200, 83, 0.3);
        }

        .btn-login:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 200, 83, 0.5);
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.8);
            border: none;
            color: white;
            font-size: 0.9rem;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 20px;
        }

        .footer-text { margin-top: 20px; font-size: 0.85rem; color: rgba(255,255,255,0.7); }
        .footer-text a { color: #00c853; text-decoration: none; font-weight: bold; }
        .footer-text a:hover { color: #69f0ae; text-decoration: underline; }

        /* Icon Mata */
        .btn-eye { cursor: pointer; color: white; background: rgba(255,255,255,0.1); border: none; }
        .btn-eye:hover { background: rgba(255,255,255,0.3); color: white; }

        /* Copyright bawah */
        .copyright-fixed {
            position: absolute; bottom: 15px; width: 100%; text-align: center;
            color: rgba(255,255,255,0.4); font-size: 0.75rem; z-index: 10;
        }
    </style>
</head>
<body>

    <div class="rain-container" id="rain"></div>

    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-mug-hot"></i>
            <h3>SF Coffee</h3>
            <p style="opacity: 0.8; font-size: 0.9rem;">Admin Panel Login</p>
        </div>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('auth/process') ?>" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                    <button class="btn btn-eye px-3" type="button" id="togglePass">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                MASUK <i class="fas fa-arrow-right ms-2"></i>
            </button>

            <div class="footer-text">
                Belum punya akun? <a href="<?= site_url('auth/register') ?>">Daftar di sini</a>
            </div>
        </form>
    </div>

    <div class="copyright-fixed">
        &copy; <?= date('Y') ?> SF Coffee. Created with Coffee & Love.
    </div>

    <script>
        // 1. SCRIPT TOGGLE PASSWORD
        const togglePass = document.getElementById('togglePass');
        const passwordInput = document.getElementById('password');
        const icon = togglePass.querySelector('i');

        togglePass.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if(type === 'text'){
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // 2. SCRIPT MEMBUAT HUJAN (Rain Generator)
        function createRain() {
            const rainContainer = document.getElementById('rain');
            const dropCount = 80; // Jumlah tetesan hujan

            for (let i = 0; i < dropCount; i++) {
                const drop = document.createElement('div');
                drop.classList.add('drop');
                
                // Posisi Random
                drop.style.left = Math.random() * 100 + 'vw';
                // Durasi jatuh random (biar tidak serentak)
                drop.style.animationDuration = Math.random() * 1 + 0.5 + 's';
                // Delay random
                drop.style.animationDelay = Math.random() * 2 + 's';
                // Opacity random
                drop.style.opacity = Math.random();

                rainContainer.appendChild(drop);
            }
        }
        createRain();
    </script>

</body>
</html>