<?php
// mahasiswa/pinjam.php
require_once __DIR__ . '/../helpers.php';
require_role('mahasiswa');

$nim = $_SESSION['user']['nim']; // FIX: ambil NIM yang benar

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_ruangan = (int) $_POST['id_ruangan'];
    $tanggal    = $_POST['tanggal_pinjam'];
    $mulai      = $_POST['waktu_mulai'];
    $selesai    = $_POST['waktu_selesai'];
    $keperluan  = mysqli_real_escape_string($conn, $_POST['keperluan']);

    // cek bentrok jadwal
    $check = mysqli_query($conn, "
        SELECT 1 FROM peminjaman
        WHERE id_ruangan = $id_ruangan
          AND tanggal_pinjam = '$tanggal'
          AND NOT (waktu_selesai <= '$mulai' OR waktu_mulai >= '$selesai')
          AND status_peminjaman IN ('menunggu','disetujui')
    ");

    if (mysqli_num_rows($check) > 0) {
        $msg = "Maaf, jadwal bentrok. Silakan pilih waktu lain.";
    } else {

        $insert = mysqli_query($conn, "
            INSERT INTO peminjaman
            (nim, id_ruangan, tanggal_pinjam, waktu_mulai, waktu_selesai, keperluan, status_peminjaman)
            VALUES
            ('$nim', $id_ruangan, '$tanggal', '$mulai', '$selesai', '$keperluan', 'menunggu')
        ");

        if ($insert) {
            $msg = "Peminjaman berhasil diajukan (status: menunggu).";
        } else {
            $msg = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}

$ru = mysqli_query($conn, "SELECT * FROM ruangan");
?>
<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css">
</head>
<body>
<div class="container">
    <h2>Ajukan Peminjaman</h2>

    <?php if ($msg): ?>
        <p class="ok"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Pilih Ruangan</label>
        <select name="id_ruangan" required>
            <?php while ($r = mysqli_fetch_assoc($ru)): ?>
                <option value="<?= $r['id_ruangan'] ?>">
                    <?= htmlspecialchars($r['nama_ruangan'] . " — " . $r['lokasi_ruangan']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal_pinjam" required>

        <label>Waktu Mulai</label>
        <input type="time" name="waktu_mulai" required>

        <label>Waktu Selesai</label>
        <input type="time" name="waktu_selesai" required>

        <label>Keperluan</label>
        <input type="text" name="keperluan" required>

        <button type="submit">Kirim</button>
    </form>

    <p><a href="dashboard.php">Kembali</a></p>
</div>
</body>
</html>
