<?php
require_once __DIR__ . '/../helpers.php';
require_role('petugas');

$id = intval($_GET['id']);
$act = $_GET['act'];

// Ambil data pendaftar
$data = mysqli_query($conn, "SELECT * FROM registrasi WHERE id_registrasi=$id");
$d = mysqli_fetch_assoc($data);

if (!$d) {
    header("Location: verifikasi_registrasi.php?msg=Data tidak ditemukan");
    exit;
}

if ($act === 'setuju') {

    // Insert ke tb_mahasiswa
    mysqli_query($conn, "
        INSERT INTO mahasiswa (nim, nama, prodi, angkatan, no_telepon, email, alamat, username)
        VALUES (
            '{$d['nim']}', '{$d['nama']}', '{$d['prodi']}',
            '{$d['angkatan']}', '{$d['no_telepon']}', '{$d['email']}',
            '{$d['alamat']}', '{$d['username']}'
        )
    ");

    // Insert ke tb_user (login)
    mysqli_query($conn, "
        INSERT INTO user (username, password, role)
        VALUES ('{$d['username']}', '{$d['password']}', 'mahasiswa')
    ");

    // Update tb_registrasi
    mysqli_query($conn, "
        UPDATE tb_registrasi SET status='disetujui' WHERE id_registrasi=$id
    ");

    header("Location: verifikasi_registrasi.php?msg=Pendaftaran disetujui");
    exit;

} elseif ($act === 'tolak') {

    mysqli_query($conn, "
        UPDATE registrasi SET status='ditolak' WHERE id_registrasi=$id
    ");

    header("Location: verifikasi_registrasi.php?msg=Pendaftaran ditolak");
    exit;

} else {
    header("Location: verifikasi_registrasi.php?msg=Perintah tidak valid");
    exit;
}
?>