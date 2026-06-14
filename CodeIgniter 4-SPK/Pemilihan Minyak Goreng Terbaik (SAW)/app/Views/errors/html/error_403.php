<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>403 - Akses Ditolak</title>

    <style>
        body {
            height: 100%;
            background: #fafafa;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            color: #777;
            font-weight: 300;
        }
        h1 {
            font-weight: lighter;
            letter-spacing: normal;
            font-size: 3rem;
            margin-top: 0;
            margin-bottom: 0;
            color: #222;
        }
        .wrap {
            max-width: 1024px;
            margin: 5rem auto;
            padding: 2rem;
            background: #fff;
            text-align: center;
            border: 1px solid #efefef;
            border-radius: 0.5rem;
            position: relative;
        }
        p {
            margin-top: 1.5rem;
            font-size: 1.2rem;
        }
        a {
            display: inline-block;
            margin-top: 1rem;
            padding: 10px 20px;
            background-color: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        a:hover {
            background-color: #4338ca;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>403</h1>
        <p>Akses Ditolak! Anda tidak memiliki izin untuk melihat halaman ini.</p>
        <a href="<?= base_url() ?>">Kembali ke Beranda</a>
    </div>
</body>
</html>
