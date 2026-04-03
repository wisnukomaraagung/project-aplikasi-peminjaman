<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Selamat Datang Di Sistem Peminjaman Ruangan</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #73b6a4ff;
    }

    header {
        background: #4880acff;
        padding: 20px;
        text-align: center;
        color: white;
        font-size: 26px;
        font-weight: bold;
    }

    .container {
        display: flex;
        width: 90%;
        margin: 20px auto;
        gap: 20px;
    }

    /* Kotak kiri dan kanan */
    .box {
        background: steelblue;
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 6px;
    }

    /* Menu kiri */
    .left {
        width: 20%;
    }
    .left a {
        display: block;
        padding: 10px;
        border-bottom: 1px solid #4f6567ff;
        text-decoration: none;
        color: #333;
    }
    .left a:hover {
        background: #87b1c5ff;
    }
    .left h3 {
        text-align: center;
        margin-bottom: 10px;
    }

    /* Konten tengah */
    .middle {
        width: 60%;
        text-align: center;
    }
    .middle img {
        width: 100%;
        border-radius: 6px;
        margin: 10px 0;
    }
    .middle a {
        text-decoration: none;
        color: #0066cc;
        font-weight: bold;
    }

    /* Kanan */
    .right {
        width: 20%;
    }
    .right a {
        display: block;
        padding: 10px;
        border-bottom: 1px solid #4f6567ff;
        text-decoration: none;
        color: #333;
    }
    .right a:hover {
        background: #87b1c5ff;
    }

    footer {
        background: #4880acff;
        padding: 15px;
        text-align: center;
        margin-top: 20px;
        color: white;
    }
</style>
</head>

<body>

<header>
    Selamat Datang di Sistem Peminjaman Ruangan Kampus
</header>

<div class="container">

    <!-- Menu Kiri -->
    <div class="box left">
        <h3>Menu</h3>
        <a href="/db_peminjaman/auth/login.php">Login</a>
        <a href="/db_peminjaman/register.php">Daftar Akun</a>
        <a href="/db_peminjaman/index.php">Home</a>
    </div>

    <!-- Konten Tengah -->
    <div class="box middle">
        <h3>Berita</h3>
        <p><b>Sistem Peminjaman Ruangan Kini Online!</b></p>

        <img src="/db_peminjaman/assets/img/berita.png" alt="gambar">

        <a href="#">Baca Selengkapnya >></a>
    </div>

    <!-- Kanan -->
    <div class="box right">
        <h3>Informasi</h3>
        <a href="#">Tentang Sistem</a>
        <a href="#">Panduan Peminjaman</a>
        <a href="#">Kontak Admin</a>
    </div>

</div>

<footer>
    Copyright © <?= date("Y"); ?> Sistem Peminjaman Ruangan Kampus
</footer>

</body>
</html>