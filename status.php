<?php
// mahasiswa/status.php
require_once __DIR__ . '/../helpers.php';
require_role('mahasiswa');
$nim = $_SESSION['user']['username'];

$res = mysqli_query($conn, "
  SELECT p.*, r.nama_ruangan
  FROM tb_peminjaman p
  JOIN tb_ruangan r ON p.id_ruangan = r.id_ruangan
  WHERE p.nim = '$nim' ORDER BY p.tanggal_pinjam DESC
");
?>
<!doctype html><html><head><link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css"></head><body>
<div class="container">
  <h2>Status Peminjaman</h2>
  <table>
    <tr><th>ID</th><th>Ruangan</th><th>Tanggal</th><th>Mulai</th><th>Selesai</<tr><th>Keperluan</th><th>Status</th></tr>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?=$row['id_peminjaman']?></td>
        <td><?=htmlspecialchars($row['nama_ruangan'])?></td>
        <td><?=$row['tanggal_pinjam']?></td>
        <td><?=$row['waktu_mulai']?></td>
        <td><?=$row['waktu_selesai']?></td>
        <td><?=$row['keperluan']?></td>
        <td><?=$row['status_peminjaman']?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
