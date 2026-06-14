<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403 — Akses Ditolak</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .wrap {
            background: #ffffff;
            border-radius: 16px;
            padding: 60px 50px;
            text-align: center;
            max-width: 550px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        .icon-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #fee2e2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 24px;
        }
        h1 {
            font-size: 5rem;
            font-weight: 700;
            color: #ef4444;
            line-height: 1;
            margin-bottom: 12px;
        }
        h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e1e2d;
            margin-bottom: 12px;
        }
        p {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 32px;
        }
        .btn-back {
            display: inline-block;
            padding: 12px 32px;
            background: #4f46e5;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background 0.2s;
        }
        .btn-back:hover { background: #4338ca; }
        .divider { border: none; border-top: 1px solid #f1f5f9; margin: 30px 0; }
        .footer-note { font-size: 0.8rem; color: #adb5bd; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="icon-circle">🚫</div>
        <h1>403</h1>
        <h2>Akses Ditolak</h2>
        <p>
            Anda tidak memiliki izin untuk mengakses halaman ini.<br>
            Silakan hubungi administrator sistem atau kembali ke halaman yang sesuai dengan hak akses Anda.
        </p>
        <a href="javascript:history.back()" class="btn-back">â† Kembali ke Halaman Sebelumnya</a>
        <hr class="divider">
        <div class="footer-note">SPK Dompet Digital — Weighted Product (WP)</div>
    </div>
</body>
</html>


