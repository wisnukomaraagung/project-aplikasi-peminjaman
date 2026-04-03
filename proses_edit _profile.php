<?php
require_once __DIR__ . '/helpers.php';
require_login();

$user = $_SESSION['user'];
$role = $user['role'];
$username = $user['username'];

// Cek apakah ada file foto diupload
$foto_name = null;

if (!empty($_FILES['foto']['name'])) {

    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg','jpeg','png','gif','webp'];

    if (in_array(strtolower($ext), $allowed)) {

        // Nama file unik
        $foto_name = $username . "_" . time() . "." . $ext;

        $target = _DIR_ . "/uploads/" . $foto_name;

        // Pindahkan file
        move_uploaded_file($_FILES['foto']['tmp_name'], $target);
    }
}

// Jika role mahasiswa → update tb_mahasiswa
if ($role === 'mahasiswa') {

    $nim = $user['nim'];

    // Update data + foto
    $sql = "UPDATE tb_mahasiswa SET 
            nama = '{$_POST['nama']}',
            prodi = '{$_POST['prodi']}',
            angkatan = '{$_POST['angkatan']}',
            no_telepon = '{$_POST['no_telepon']}',
            email = '{$_POST['email']}',
            alamat = '{$_POST['alamat']}'";

    if ($foto_name) {
        $sql .= ", foto = '$foto_name'";
    }

    $sql .= " WHERE nim = '$nim'";

    mysqli_query($conn, $sql);
}

// Jika petugas
elseif ($role === 'petugas') {
    
    $sql = "UPDATE tb_petugas SET 
            nama_petugas = '{$_POST['nama_petugas']}',
            jabatan = '{$_POST['jabatan']}',
            no_telepon = '{$_POST['no_telepon']}',
            email = '{$_POST['email']}'";

    if ($foto_name) {
        $sql .= ", foto = '$foto_name'";
    }

    $sql .= " WHERE username = '$username'";

    mysqli_query($conn, $sql);
}

// Jika admin hanya edit nama saja
else {
    // jika admin ingin foto juga tambahkan sendiri
}

// Redirect
header("Location: profile.php?msg=Profil berhasil diperbarui!");
exit;