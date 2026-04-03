<?php
// admin/ruangan.php
require_once __DIR__ . '/../helpers.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_ruangan']);
    $kap = intval($_POST['kapasitas_ruangan']);
    $lok = mysqli_real_escape_string($conn, $_POST['lokasi_ruangan']);
    mysqli_query($conn, "INSERT INTO tb_ruangan (nama_ruangan, kapasitas_ruangan, lokasi_ruangan) VALUES ('$nama',$kap,'$lok')");
    header("Location: ruangan.php");
    exit;
}

if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    mysqli_query($conn, "DELETE FROM tb_ruangan WHERE id_ruangan=$id");
    header("Location: ruangan.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM tb_ruangan ORDER BY id_ruangan");
?>
<!doctype html><html><head><link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css"></head><body>
<div class="container">
  <h2>Kelola Ruangan</h2>
  <form method="post">
    <input name="nama_ruangan" placeholder="Nama Ruangan" required>
    <input name="kapasitas_ruangan" placeholder="Kapasitas" required type="number">
    <input name="lokasi_ruangan" placeholder="Lokasi (contoh: Gedung A - Lt 1)" required>
    <button name="add" type="submit">Tambah Ruangan</button>
  </form>

  <h3>Daftar Ruangan</h3>
  <table><tr><th>ID</th><th>Nama</th><th>Kapasitas</th><th>Lokasi</th><th>Aksi</th></tr>
  <?php while($r = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><?=$r['id_ruangan']?></td>
      <td><?=htmlspecialchars($r['nama_ruangan'])?></td>
      <td><?=$r['kapasitas_ruangan']?></td>
      <td><?=htmlspecialchars($r['lokasi_ruangan'])?></td>
      <td><a href="ruangan.php?del=<?=$r['id_ruangan']?>" onclick="return confirm('Hapus?')">Hapus</a></td>
    </tr>
  <?php endwhile; ?>
  </table>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
