<?php
require_once __DIR__ . '/helpers.php';
require_login(); // semua role wajib login

$user = $_SESSION['user'];
$username = $user['username'];
$role = $user['role'];

// Siapkan variabel data (anti undefined/null)
$data = [
    'nim'          => '',
    'nama'         => '',
    'prodi'        => '',
    'angkatan'     => '',
    'no_telepon'   => '',
    'email'        => '',
    'alamat'       => '',
    'nama_petugas' => '',
    'jabatan'      => '',
    'username'     => $username,
    'foto'         => ''
];

// =======================
// ROLE: MAHASISWA
// =======================
if ($role === 'mahasiswa') {

    $nim = $user['nim'] ?? null;

    if ($nim) {
        $q = mysqli_query($conn, "SELECT * FROM tb_mahasiswa WHERE nim='$nim' LIMIT 1");

        if ($q && mysqli_num_rows($q) === 1) {
            $data = mysqli_fetch_assoc($q);
        }
    }

// =======================
// ROLE: PETUGAS
// =======================
} elseif ($role === 'petugas') {

    $q = mysqli_query($conn, "SELECT * FROM tb_petugas WHERE username='$username' LIMIT 1");

    if ($q && mysqli_num_rows($q) === 1) {
        $data = mysqli_fetch_assoc($q);
    }

// =======================
// ROLE: ADMIN
// =======================
} else {

    $data = [
        'username' => $username,
        'nama'     => 'Admin Sistem',
        'foto'     => ''
    ];
}


// Dashboard link per role
$dashboard = match($role) {
    'mahasiswa' => '/db_peminjaman/mahasiswa/dashboard.php',
    'petugas'   => '/db_peminjaman/petugas/dashboard.php',
    'admin'     => '/db_peminjaman/admin/dashboard.php',
    default     => '/db_peminjaman/'
};
?>
<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css">
    <style>
        .profile-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            width: 450px;
            margin: auto;
        }
        table td:first-child {
            font-weight: bold;
            width: 140px;
        }
        .pp {
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            display:block;
            margin:10px auto 20px;
            border:3px solid #ddd;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-box">
        <h2>Profil Pengguna</h2>

        <!-- ========================
             FOTO PROFIL (BARU)
        ============================ -->
        <?php if (!empty($data['foto'])): ?>
            <img src="/db_peminjaman/uploads/<?= htmlspecialchars($data['foto']) ?>" class="pp">
        <?php else: ?>
            <img src="/db_peminjaman/assets/img/default_pp.png" class="pp">
        <?php endif; ?>

        <table>

        <?php if ($role === 'mahasiswa'): ?>
            <tr><td>NIM</td><td><?= htmlspecialchars($data['nim']) ?></td></tr>
            <tr><td>Nama</td><td><?= htmlspecialchars($data['nama']) ?></td></tr>
            <tr><td>Prodi</td><td><?= htmlspecialchars($data['prodi']) ?></td></tr>
            <tr><td>Angkatan</td><td><?= htmlspecialchars($data['angkatan']) ?></td></tr>
            <tr><td>No Telepon</td><td><?= htmlspecialchars($data['no_telepon']) ?></td></tr>
            <tr><td>Email</td><td><?= htmlspecialchars($data['email']) ?></td></tr>
            <tr><td>Alamat</td><td><?= htmlspecialchars($data['alamat']) ?></td></tr>

        <?php elseif ($role === 'petugas'): ?>
            <tr><td>Username</td><td><?= htmlspecialchars($data['username']) ?></td></tr>
            <tr><td>Nama</td><td><?= htmlspecialchars($data['nama_petugas']) ?></td></tr>
            <tr><td>Jabatan</td><td><?= htmlspecialchars($data['jabatan']) ?></td></tr>
            <tr><td>No Telepon</td><td><?= htmlspecialchars($data['no_telepon']) ?></td></tr>
            <tr><td>Email</td><td><?= htmlspecialchars($data['email']) ?></td></tr>

        <?php else: ?>
            <tr><td>Username</td><td><?= htmlspecialchars($data['username']) ?></td></tr>
            <tr><td>Nama</td><td><?= htmlspecialchars($data['nama']) ?></td></tr>
            <tr><td>Role</td><td>Administrator</td></tr>
        <?php endif; ?>

        </table>

        <br>
        <a href="<?= $dashboard ?>">Kembali ke Dashboard</a>
        <br><br>
        <a href="edit_profile.php">Edit Profil</a>
    </div>
</div>

</body>
</html>