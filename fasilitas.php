<?php
// admin/fasilitas.php
require_once __DIR__ . '/../helpers.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $idr = intval($_POST['id_ruangan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_fasilitas']);
    $jumlah = intval($_POST['jumlah']);
    $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);
    mysqli_query($conn, "INSERT INTO tb_fasilitas (id_ruangan,nama_fasilitas,jumlah,kondisi) VALUES ($idr,'$nama',$jumlah,'$kondisi')");
    header("Location: fasilitas.php");
    exit;
}

$ru = mysqli_query($conn, "SELECT * FROM tb_ruangan");
$res = mysqli_query($conn, "SELECT f.*, r.nama_ruangan FROM tb_fasilitas f JOIN tb_ruangan r ON f.id_ruangan=r.id_ruangan");
?>
<!doctype html><html><head><link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css"></head><body>
<div class="container">
  <h2>Kelola Fasilitas</h2>
  <form method="post">
    <select name="id_ruangan" required>
      <?php while($r = mysqli_fetch_assoc($ru)): ?>
        <option value="<?=$r['id_ruangan']?>"><?=htmlspecialchars($r['nama_ruangan'])?></option>
      <?php endwhile; ?>
    </select>
    <input name="nama_fasilitas" placeholder="Nama Fasilitas" required>
    <input name="jumlah" placeholder="Jumlah" type="number" required>
    <select name="kondisi">
      <option value="baik">baik</option>
      <option value="rusak ringan">rusak ringan</option>
      <option value="perlu perbaikan">perlu perbaikan</option>
    </select>
    <button name="add" type="submit">Tambah</button>
  </form>

  <h3>Daftar Fasilitas</h3>
  <table><tr><th>ID</th><th>Ruangan</th><th>Nama</th><th>Jumlah</th><th>Kondisi</th></tr>
  <?php while($f = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><?=$f['id_fasilitas']?></td>
      <td><?=htmlspecialchars($f['nama_ruangan'])?></td>
      <td><?=htmlspecialchars($f['nama_fasilitas'])?></td>
      <td><?=$f['jumlah']?></td>
      <td><?=htmlspecialchars($f['kondisi'])?></td>
    </tr>
  <?php endwhile; ?>
  </table>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
