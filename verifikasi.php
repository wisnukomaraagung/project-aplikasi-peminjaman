<?php
// petugas/verifikasi.php
require_once __DIR__ . '/../helpers.php';
require_role('petugas');

$q = mysqli_query($conn, "
  SELECT p.*, m.nama AS nama_mhs, r.nama_ruangan
  FROM peminjaman p
  JOIN mahasiswa m ON p.nim = m.nim
  JOIN ruangan r ON p.id_ruangan = r.id_ruangan
  WHERE p.status_peminjaman = 'menunggu'
  ORDER BY p.tanggal_pinjam ASC
");
?>_
<!doctype html><html><head><link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css"></head><body>
<div class="container">
  <h2>Verifikasi Peminjaman</h2>
  <?php while($row = mysqli_fetch_assoc($q)): ?>
    <div class="card">
      <b><?=htmlspecialchars($row['nama_mhs'])?></b> — <?=htmlspecialchars($row['nama_ruangan'])?>
      <br>Tanggal: <?=$row['tanggal_pinjam']?> (<?=$row['waktu_mulai']?> - <?=$row['waktu_selesai']?>)
      <br>Keperluan: <?=$row['keperluan']?>
      <br>
      <a href="action.php?act=setuju&id=<?=$row['id_peminjaman']?>">Setujui</a> |
      <a href="action.php?act=tolak&id=<?=$row['id_peminjaman']?>">Tolak</a>
    </div>
  <?php endwhile; ?>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
