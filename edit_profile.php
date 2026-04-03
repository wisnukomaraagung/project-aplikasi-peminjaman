<?php
require_once __DIR__ . '/helpers.php';
require_login();

$user = $_SESSION['user'];
$username = $user['username'];
$role = $user['role'];

// --- SIAPKAN DATA DEFAULT ---
$data = [
    'nim' => '',
    'nama' => '',
    'prodi' => '',
    'angkatan' => '',
    'no_telepon' => '',
    'email' => '',
    'alamat' => '',
    'nama_petugas' => '',
    'jabatan' => '',
    'username' => $username,
    'foto' => ''
];

// --- AMBIL DATA SESUAI ROLE ---
if ($role === 'mahasiswa') {

    $nim = $user['nim'] ?? null;

    if ($nim) {
        $nim_safe = mysqli_real_escape_string($conn, $nim);
        $q = mysqli_query($conn, "SELECT * FROM tb_mahasiswa WHERE nim='$nim_safe' LIMIT 1");

        if ($q && mysqli_num_rows($q) > 0) {
            $data = mysqli_fetch_assoc($q);
        }
    }

} elseif ($role === 'petugas') {

    $username_safe = mysqli_real_escape_string($conn, $username);
    $q = mysqli_query($conn, "SELECT * FROM tb_petugas WHERE username='$username_safe' LIMIT 1");

    if ($q && mysqli_num_rows($q) > 0) {
        $data = mysqli_fetch_assoc($q);
    }
}

// =====================
// PROSES UPDATE + FOTO
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- PROSES UPLOAD FOTO ---
    $foto_baru = $data['foto']; // default tetap foto lama

    if (!empty($_FILES['foto']['name'])) {
        $nama_file = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        // cek format valid
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {

            // generate nama acak
            $nama_baru = time() . "_" . rand(1000,9999) . "." . $ext;

            // upload ke folder uploads
            if (move_uploaded_file($tmp, __DIR__ . "/uploads/" . $nama_baru)) {

                // hapus foto lama jika ada
                if (!empty($data['foto']) && file_exists(__DIR__ . "/uploads/" . $data['foto'])) {
                    unlink(__DIR__ . "/uploads/" . $data['foto']);
                }

                $foto_baru = $nama_baru;
            }
        }
    }

    // ====================
    // UPDATE MAHASISWA
    // ====================
    if ($role === 'mahasiswa') {

        $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
        $prodi      = mysqli_real_escape_string($conn, $_POST['prodi']);
        $angkatan   = mysqli_real_escape_string($conn, $_POST['angkatan']);
        $nohp       = mysqli_real_escape_string($conn, $_POST['no_telepon']);
        $email      = mysqli_real_escape_string($conn, $_POST['email']);
        $alamat     = mysqli_real_escape_string($conn, $_POST['alamat']);

        mysqli_query($conn, "
            UPDATE tb_mahasiswa SET
                nama='$nama',
                prodi='$prodi',
                angkatan='$angkatan',
                no_telepon='$nohp',
                email='$email',
                alamat='$alamat',
                foto='$foto_baru'
            WHERE nim='$nim_safe'
        ");

        header("Location: profile.php");
        exit;

    }

    // ====================
    // UPDATE PETUGAS
    // ====================
    elseif ($role === 'petugas') {

        $nama = mysqli_real_escape_string($conn, $_POST['nama_petugas']);
        $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
        $nohp = mysqli_real_escape_string($conn, $_POST['no_telepon']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        mysqli_query($conn, "
            UPDATE tb_petugas SET
                nama_petugas='$nama',
                jabatan='$jabatan',
                no_telepon='$nohp',
                email='$email',
                foto='$foto_baru'
            WHERE username='$username_safe'
        ");

        header("Location: profile.php");
        exit;
    }
}

?>
<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css">
    <style>
        .box {
            width: 450px;
            background: #fff;
            padding: 20px;
            margin: auto;
            border-radius: 8px;
        }
        input, textarea {
            width: 100%;
            padding: 7px;
            margin-bottom: 10px;
        }
        .pp {
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            display:block;
            margin:10px auto;
            border:3px solid #ddd;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="box">
        <h2>Edit Profil</h2>

        <!-- FOTO PROFIL -->
        <?php if (!empty($data['foto'])): ?>
            <img src="/db_peminjaman/uploads/<?= htmlspecialchars($data['foto']) ?>" class="pp">
        <?php else: ?>
            <img src="/db_peminjaman/assets/img/default_pp.png" class="pp">
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

        <?php if ($role === 'mahasiswa'): ?>

            <label>Nama</label>
            <input name="nama" value="<?= htmlspecialchars($data['nama']) ?>">

            <label>Prodi</label>
            <input name="prodi" value="<?= htmlspecialchars($data['prodi']) ?>">

            <label>Angkatan</label>
            <input name="angkatan" value="<?= htmlspecialchars($data['angkatan']) ?>">

            <label>No Telepon</label>
            <input name="no_telepon" value="<?= htmlspecialchars($data['no_telepon']) ?>">

            <label>Email</label>
            <input name="email" value="<?= htmlspecialchars($data['email']) ?>">

            <label>Alamat</label>
            <textarea name="alamat"><?= htmlspecialchars($data['alamat']) ?></textarea>

        <?php elseif ($role === 'petugas'): ?>

            <label>Nama</label>
            <input name="nama_petugas" value="<?= htmlspecialchars($data['nama_petugas']) ?>">

            <label>Jabatan</label>
            <input name="jabatan" value="<?= htmlspecialchars($data['jabatan']) ?>">

            <label>No Telepon</label>
            <input name="no_telepon" value="<?= htmlspecialchars($data['no_telepon']) ?>">

            <label>Email</label>
            <input name="email" value="<?= htmlspecialchars($data['email']) ?>">

        <?php endif; ?>

            <label>Foto Profil (jpg/png)</label>
            <input type="file" name="foto">

            <button type="submit">Simpan</button>
        </form>

        <br>
        <a href="profile.php">Kembali</a>
    </div>
</div>

</body>
</html>