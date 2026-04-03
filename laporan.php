<?php
// admin/laporan.php
require_once __DIR__ . '/../helpers.php';
require_role('admin');

if (isset($_GET['export']) && $_GET['export']=='csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_peminjaman.csv');
    $out = fopen('php://output','w');
    fputcsv($out, ['id_peminjaman','nim','nama','ruangan','tanggal','mulai','selesai','status']);
    $rs = mysqli_query($conn, "SELECT p.*, m.nama, r.nama_ruangan FROM peminjaman p JOIN tb_mahasiswa m ON p.nim=m.nim JOIN tb_ruangan r ON p.id_ruangan=r.id_ruangan");
    while($row = mysqli_fetch_assoc($rs)) {
        fputcsv($out, [$row['id_peminjaman'],$row['nim'],$row['nama'],$row['nama_ruangan'],$row['tanggal_pinjam'],$row['waktu_mulai'],$row['waktu_selesai'],$row['status_peminjaman']]);
    }
    fclose($out);
    exit;
}

$res = mysqli_query($conn, "SELECT p.*, m.nama, r.nama_ruangan FROM tb_peminjaman p JOIN tb_mahasiswa m ON p.nim=m.nim JOIN tb_ruangan r ON p.id_ruangan=r.id_ruangan ORDER BY p.tanggal_pinjam DESC");
?>
<!doctype html><html><head><link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css"></head><body>
<div class="container">
  <h2>Laporan Peminjaman</h2>
  <p><a href="laporan.php?export=csv">Export CSV</a></p>
  <table><tr><th>ID Peminjaman</th><th>NIM</th><th>Nama</th><th>Ruangan</th><th>Tanggal</th><th>Mulai</th><th>Selesai</th><th>Keperluan</th><th>Status</th></tr>
  <?php while($r = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><?=$r['id_peminjaman']?></td>
      <td><?=$r['nim']?></td>
      <td><?=htmlspecialchars($r['nama'])?></td>
      <td><?=htmlspecialchars($r['nama_ruangan'])?></td>
      <td><?=$r['tanggal_pinjam']?></td>
      <td><?=$r['waktu_mulai']?></td>
      <td><?=$r['waktu_selesai']?></td>
      <td><?=$r['keperluan']?></td>
      <td><?=$r['status_peminjaman']?></td>
    </tr>
  <?php endwhile; ?>
  </table>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
