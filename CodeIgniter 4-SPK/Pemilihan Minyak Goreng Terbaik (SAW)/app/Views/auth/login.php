<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login — SPK Pemilihan Minyak Goreng Terbaik') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root { --warna-primer: #4f46e5; }
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            overflow: hidden;
        }
        .login-header {
            background-color: var(--warna-primer);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        .login-header i { font-size: 3rem; margin-bottom: 10px; }
        .btn-login {
            background-color: var(--warna-primer);
            color: white;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover { background-color: #4338ca; color: white; transform: translateY(-1px); box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2); }
        .input-group-text { background-color: #f8fafc; cursor: pointer; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus { box-shadow: none; border-color: #dee2e6; }
        .input-group:focus-within .input-group-text, 
        .input-group:focus-within .form-control { border-color: var(--warna-primer); }
    </style>
</head>
<body>

    <div class="card login-card">
        <div class="login-header" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
            <div class="mb-3 d-inline-flex align-items-center justify-content-center bg-white text-indigo shadow-sm" style="width: 70px; height: 70px; border-radius: 50%; color: #4f46e5;">
                <i class="fa-solid fa-tint" style="font-size: 2.5rem; margin: 0;"></i>
            </div>
            <h4 class="fw-bold mb-0">SPK Minyak Goreng Terbaik</h4>
            <p class="mb-0 mt-1" style="opacity: 0.8;">Masuk ke Sistem</p>
        </div>
        <div class="card-body p-4">
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/login/proses') ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email..." value="<?= old('email') ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password..." required>
                        <span class="input-group-text" id="togglePassword"><i class="fa-solid fa-eye"></i></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">LOGIN</button>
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