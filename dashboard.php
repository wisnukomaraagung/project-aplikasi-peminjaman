<?php
require_once __DIR__ . '/../helpers.php';
require_role('petugas');
?>
<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css">
</head>
<body>
<div class="container">
    <h2>Dashboard Petugas</h2>

    <ul class="menu">
        <li><a href="verifikasi.php">Verifikasi Peminjaman</a></li>
        <li><a href="verifikasi_registrasi.php">Verifikasi Registrasi Mahasiswa</a></li>
        <li><a href="/db_peminjaman/auth/logout.php">Logout</a></li>
    </ul>

</div>
</body>
</html>