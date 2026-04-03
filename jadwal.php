<?php
// admin/jadwal.php
require_once __DIR__ . '/../helpers.php';
require_role('admin');

if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status_ruangan FROM tb_jadwal_ruangan WHERE id_jadwal=$id"));
    if ($row) {
        $new = $row['status_ruangan'] === 'digunakan' ? 'tersedia' : 'digunakan';
        mysqli_query($conn, "UPDATE tb_jadwal_ruangan SET status_ruangan='$new' WHERE id_jadwal=$id");
    }
    header("Location: jadwal.php");
    exit;
}

$res = mysqli_query($conn, "SELECT j.*, r.nama_ruangan FROM tb_jadwal_ruangan j JOIN tb_ruangan r ON j.id_ruangan=r.id_ruangan ORDER BY j.tanggal");
?>
<!doctype html><html><head><link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css"></head><body>
<div class="container">
  <h2>Kelola Jadwal</h2>
  <table><tr><th>ID</th><th>Ruangan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
  <?php while($row = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><?=$row['id_jadwal']?></td>
      <td><?=htmlspecialchars($row['nama_ruangan'])?></td>
      <td><?=$row['tanggal']?></td>
      <td><?=$row['status_ruangan']?></td>
      <td><a href="jadwal.php?toggle=<?=$row['id_jadwal']?>">Toggle</a></td>
    </tr>
  <?php endwhile;?>
  </table>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
