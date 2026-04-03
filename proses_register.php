<?php
// proses_register.php
require_once __DIR__ . '/config/database.php';

// Ambil data dari form
$nim         = $_POST['nim'];
$nama        = $_POST['nama'];
$prodi       = $_POST['prodi'];
$angkatan    = $_POST['angkatan'];
$no_telepon  = $_POST['no_telepon'];
$email       = $_POST['email'];
$alamat      = $_POST['alamat'];
$username    = $_POST['username'];
$password    = $_POST['password'];

// ---- Validasi: apakah username sudah dipakai? ----
$c1 = mysqli_query($conn, "SELECT * FROM registrasi WHERE username='$username'");
$c2 = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

if (mysqli_num_rows($c1) > 0 || mysqli_num_rows($c2) > 0) {
    header("Location: register.php?msg=Username sudah digunakan!");
    exit;
}

// ---- Validasi: nim harus unik ----
$c3 = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$c4 = mysqli_query($conn, "SELECT * FROM registrasi WHERE nim='$nim'");

if (mysqli_num_rows($c3) > 0 || mysqli_num_rows($c4) > 0) {
    header("Location: register.php?msg=NIM sudah terdaftar sebelumnya!");
    exit;
}

// ---- HASH PASSWORD ----
$hashed = password_hash($password, PASSWORD_DEFAULT);

// ---- INSERT ke registrasi ----
$sql = "INSERT INTO registrasi 
        (nim, nama, prodi, angkatan, no_telepon, email, alamat, username, password, status)
        VALUES 
        ('$nim', '$nama', '$prodi', '$angkatan', '$no_telepon', '$email', '$alamat', '$username', '$hashed', 'menunggu')";

if (mysqli_query($conn, $sql)) {
    header("Location: register.php?msg=Pendaftaran berhasil! Tunggu verifikasi petugas.");
} else {
    header("Location: register.php?msg=Gagal menyimpan data. Coba lagi.");
}
exit;
?>