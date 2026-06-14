<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login — SPK Pemilihan Pupuk untuk Petani') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root { --warna-primer: #16a34a; } /* Green Fertilizer Theme */
        body { 
            background: url('https://images.unsplash.com/photo-1592982537447-6f23dbb77520?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed; 
            background-size: cover;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            position: relative;
        }
        
        /* Dark overlay to make form readable */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
            z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .login-header {
            background-color: var(--warna-primer);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        .login-header i {
            font-size: 3rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(22, 163, 74, 0.25);
            border-color: var(--warna-primer);
        }
        .btn-login {
            background-color: var(--warna-primer);
            color: white;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover { 
            background-color: #15803d; 
            color: white;
            transform: translateY(-2px);
        }
        .input-group-text { background-color: transparent; cursor: pointer; border: 1px solid #e9ecef;}
    </style>
</head>
<body>

    <div class="card login-card">
        <div class="login-header">
            <i class="fa-solid fa-seedling"></i>
            <h4 class="fw-bold mb-0">SPK Pemilihan Pupuk</h4>
            <p class="mb-0 mt-1" style="opacity: 0.9;">Masuk ke Sistem Pendukung Keputusan</p>
        </div>
        <div class="card-body p-4">
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 8px; font-size:0.9rem;">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px; font-size:0.9rem;">
                    <i class="fa-solid fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login/proses') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label class="form-label text-muted fw-bold" style="font-size: 0.85rem;">ALAMAT EMAIL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="admin@spk.com" required autofocus value="<?= old('email') ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-bold" style="font-size: 0.85rem;">KATA SANDI</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 ps-0 border-end-0" placeholder="••••••••" required>
                        <span class="input-group-text bg-light text-muted border-start-0" id="togglePassword">
                            <i class="fa-solid fa-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-login btn-block">Masuk ke Dashboard <i class="fa-solid fa-arrow-right ms-1"></i></button>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">Demo Akun: <br> <strong>admin@spk.com</strong> (admin123)</p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>