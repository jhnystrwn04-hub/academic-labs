<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Ratu Aksesoris SCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Decorative background elements */
        body::before {
            content: "";
            position: absolute;
            top: -20%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(37,99,235,0.15) 0%, rgba(37,99,235,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }

        body::after {
            content: "";
            position: absolute;
            bottom: -15%;
            left: -5%;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(212,175,55,0.1) 0%, rgba(212,175,55,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }

        /* Main card container */
        .login-container {
            width: 100%;
            max-width: 460px;
            padding: 1.5rem;
            position: relative;
            z-index: 2;
        }

        .premium-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(0px);
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.35), 0 1px 2px rgba(0,0,0,0.05);
            padding: 2.2rem 2rem;
            transition: transform 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* Brand header */
        .brand-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(145deg, #d4af37, #f5e7a3);
            margin: 0 auto 1rem auto;
            border-radius: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 800;
            color: #0f172a;
            box-shadow: 0 12px 20px -8px rgba(0,0,0,0.2);
        }

        .brand-title {
            font-weight: 800;
            font-size: 1.7rem;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #0f172a, #334155);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 0.25rem;
        }

        .brand-sub {
            font-size: 0.8rem;
            color: #5b6e8c;
            font-weight: 500;
        }

        /* Form styling */
        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #334155;
            margin-bottom: 0.5rem;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 1.25rem;
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
            z-index: 10;
        }

        .form-control-premium {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.6rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
            background: #ffffff;
        }

        .form-control-premium:focus {
            border-color: #d4af37;
            outline: none;
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
        }

        .btn-login {
            background: linear-gradient(95deg, #0f172a, #1e293b);
            border: none;
            padding: 0.9rem;
            font-weight: 600;
            border-radius: 1.2rem;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: all 0.25s;
            box-shadow: 0 8px 14px -6px rgba(0,0,0,0.2);
            width: 100%;
            color: white;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            background: linear-gradient(95deg, #1e293b, #0f172a);
            box-shadow: 0 12px 20px -8px rgba(0,0,0,0.3);
        }

        .btn-login i {
            margin-right: 8px;
        }

        /* Alert premium */
        .alert-premium {
            background: #fee2e2;
            border-left: 4px solid #dc2626;
            border-radius: 1rem;
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
            color: #991b1b;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-premium i {
            font-size: 1.1rem;
        }

        /* Additional extras */
        .helper-text {
            font-size: 0.7rem;
            text-align: center;
            margin-top: 1.5rem;
            color: #697a99;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .premium-card {
                padding: 1.8rem 1.2rem;
            }
            .brand-title {
                font-size: 1.4rem;
            }
        }

        /* subtle animation */
        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .premium-card {
            animation: fadeSlide 0.5s ease-out;
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="premium-card">
        <div class="brand-header">
            <div class="logo-circle">
                <i class="fas fa-crown"></i>
            </div>
            <div class="brand-title">Ratu Aksesoris</div>
            <div class="brand-sub">Supply Chain Management System</div>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert-premium">
                <i class="fas fa-exclamation-circle"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/auth/process') ?>" method="post">
            <?= csrf_field() ?>
            <div class="input-group-custom">
                <span class="input-icon"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control-premium" id="username" name="username" placeholder="Username" required autofocus>
            </div>
            <div class="input-group-custom">
                <span class="input-icon"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control-premium" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i> Masuk ke Dashboard
            </button>
        </form>
        <div class="helper-text">
            <i class="fas fa-shield-alt"></i> Sistem terenkripsi & aman
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>