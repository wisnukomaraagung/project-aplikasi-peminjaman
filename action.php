<?php
// petugas/action.php
require_once __DIR__ . '/../helpers.php';
require_role('petugas');

$act = $_GET['act'] ?? '';
$id = intval($_GET['id'] ?? 0);
$petugas_id = $_SESSION['user']['id_user']; // asumsi id_user == id_petugas

if ($id > 0 && in_array($act, ['setuju','tolak'])) {
    if ($act === 'setuju') {
        mysqli_query($conn, "UPDATE tb_peminjaman SET status_peminjaman='disetujui' WHERE id_peminjaman=$id");
        mysqli_query($conn, "INSERT INTO tb_verifikasi (id_peminjaman, id_petugas, tanggal_verifikasi, status_verifikasi)
            VALUES ($id, $petugas_id, CURDATE(), 'disetujui')");
    } else {
        mysqli_query($conn, "UPDATE tb_peminjaman SET status_peminjaman='ditolak' WHERE id_peminjaman=$id");
        mysqli_query($conn, "INSERT INTO tb_verifikasi (id_peminjaman, id_petugas, tanggal_verifikasi, status_verifikasi)
            VALUES ($id, $petugas_id, CURDATE(), 'ditolak')");
    }
}
header("Location: verifikasi.php");
exit;
