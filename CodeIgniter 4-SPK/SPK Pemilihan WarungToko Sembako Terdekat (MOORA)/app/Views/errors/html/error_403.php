<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏪</text></svg>">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #4f46e5 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .container {
            text-align: center;
            background: #fff;
            padding: 3rem 2.5rem;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.2);
            max-width: 480px;
            width: 90%;
        }
        .code {
            font-size: 6rem;
            font-weight: 900;
            color: #4f46e5;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        .emoji { font-size: 3rem; margin-bottom: 1rem; display: block; }
        h2 { font-size: 1.5rem; color: #1e1b4b; margin-bottom: 0.75rem; }
        p { color: #6b7280; margin-bottom: 1.5rem; line-height: 1.6; }
        a {
            display: inline-block;
            background: #4f46e5;
            color: #fff;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s;
        }
        a:hover { background: #4338ca; }
    </style>
</head>
<body>
    <div class="container">
        <span class="emoji">🔒</span>
        <div class="code">403</div>
        <h2>Akses Ditolak</h2>
        <p>
            Anda tidak memiliki izin untuk mengakses halaman ini.<br>
            Silakan login dengan akun yang memiliki hak akses yang sesuai.
        </p>
        <a href="<?= base_url('/dashboard') ?>">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
