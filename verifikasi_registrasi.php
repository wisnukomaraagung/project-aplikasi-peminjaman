<?php
require_once __DIR__ . '/../helpers.php';
require_role('petugas');

// Ambil semua pendaftar yang belum diverifikasi
$q = mysqli_query($conn, "
    SELECT * FROM registrasi
    WHERE status = 'menunggu'
    ORDER BY nim ASC
");
?>
<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css">
</head>
<body>
<div class="container">
    <h2>Verifikasi Pendaftaran Mahasiswa</h2>

    <?php if (isset($_GET['msg'])): ?>
        <p class="info"><?= htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>

    <?php while ($r = mysqli_fetch_assoc($q)): ?>
        <div class="card">
            <b><?= htmlspecialchars($r['nama']); ?></b> (<?= $r['nim']; ?>)
            <br>Prodi: <?= htmlspecialchars($r['prodi']); ?> — Angkatan: <?= $r['angkatan']; ?>
            <br>No HP: <?= htmlspecialchars($r['no_telepon']); ?>
            <br>Email: <?= htmlspecialchars($r['email']); ?>
            <br>Alamat: <?= htmlspecialchars($r['alamat']); ?>
            <br>Username: <b><?= htmlspecialchars($r['username']); ?></b>
            <br><br>
            <a href="action_registrasi.php?act=setuju&id=<?= $r['id_registrasi']; ?>">✔ Setujui</a> |
            <a href="action_registrasi.php?act=tolak&id=<?= $r['id_registrasi']; ?>">✖ Tolak</a>
        </div>
    <?php endwhile; ?>

    <p><a href="dashboard.php">Kembali</a></p>
</div>
</body>
</html>