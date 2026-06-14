<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login — SPK Pemilihan Toko Sembako') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root { --warna-primer: #ea580c; /* Orange Sembako */ }
        body { 
            background-color: #f8f9fa; 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-wrapper {
            max-width: 900px;
            width: 90%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            background: #fff;
        }
        .login-info {
            background: linear-gradient(135deg, var(--warna-primer) 0%, #c2410c 100%);
            color: white;
            padding: 40px;
            width: 45%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form {
            padding: 40px;
            width: 55%;
        }
        .login-info h2 { font-weight: 800; font-size: 2.2rem; }
        .login-info i { font-size: 5rem; margin-bottom: 20px; opacity: 0.9; }
        .btn-login {
            background-color: var(--warna-primer);
            color: white;
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
            border: none;
        }
        .btn-login:hover { background-color: #c2410c; color: white;}
        .input-group-text { background-color: #f8f9fa; cursor: pointer; border-right: none; }
        .form-control { border-left: none; background-color: #f8f9fa; }
        .form-control:focus { box-shadow: none; border-color: #ced4da; }
        
        @media (max-width: 768px) {
            .login-wrapper { flex-direction: column; max-width: 450px; }
            .login-info, .login-form { width: 100%; padding: 30px; }
            .login-info { text-align: center; border-radius: 15px 15px 0 0; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-info text-center text-md-start">
            <i class="fa-solid fa-store"></i>
            <h2>Selamat Datang!</h2>
            <p class="mb-0 mt-3" style="font-size: 1.1rem; opacity: 0.9;">Sistem Pendukung Keputusan Pemilihan Toko Sembako Terdekat Menggunakan Metode MOORA.</p>
        </div>
        <div class="login-form">
            <div class="mb-4">
                <h4 class="fw-bold mb-1">Login Akun</h4>
                <p class="text-muted">Silakan masukkan email dan password Anda.</p>
            </div>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/login/proses') ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <span class="input-group-text"><i class="fa-solid fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="<?= old('email') ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <span class="input-group-text"><i class="fa-solid fa-key text-muted"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                        <span class="input-group-text" id="togglePassword"><i class="fa-solid fa-eye text-muted"></i></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100 shadow-sm mt-2">LOGIN SEKARANG</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#togglePassword').on('click', function() {
                let passInput = $('#password');
                let icon = $(this).find('i');
                if (passInput.attr('type') === 'password') {
                    passInput.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passInput.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });
    </script>
    
    <?php if (session()->getFlashdata('info')): ?>
    <script>
        Swal.fire({icon: 'info', title: 'Informasi', text: '<?= session()->getFlashdata('info') ?>', timer: 2000, showConfirmButton: false});
    </script>
    <?php endif; ?>

</body>
</html>
