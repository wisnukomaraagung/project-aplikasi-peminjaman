<?php
// auth/login.php
require_once __DIR__ . '/../config/database.php';
session_start();

$error = '';

// pastikan koneksi DB ada
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ambil input
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    // ambil user
    $queryUser = mysqli_query(
        $conn,
        "SELECT * FROM user WHERE username='$username' LIMIT 1"
    );

    if ($queryUser && mysqli_num_rows($queryUser) === 1) {

        $u = mysqli_fetch_assoc($queryUser);

        // ================= VERIFIKASI PASSWORD (PLAINTEXT) =================
        if ($password === $u['password']) {

            unset($u['password']); // jangan simpan password di session
            $_SESSION['user'] = $u;

            // ambil NIM jika role mahasiswa
            if ($u['role'] === 'mahasiswa') {

                $queryMhs = mysqli_query(
                    $conn,
                    "SELECT nim FROM mahasiswa WHERE username='$username' LIMIT 1"
                );

                if ($queryMhs && mysqli_num_rows($queryMhs) === 1) {
                    $m = mysqli_fetch_assoc($queryMhs);
                    $_SESSION['user']['nim'] = $m['nim'];
                }
            }

            // redirect sesuai role
            if ($u['role'] === 'admin') {
                header("Location: /db_peminjaman/admin/dashboard.php");
            } elseif ($u['role'] === 'petugas') {
                header("Location: /db_peminjaman/petugas/dashboard.php");
            } else {
                header("Location: /db_peminjaman/mahasiswa/dashboard.php");
            }
            exit;

        } else {
            $error = "Username atau password salah";
        }

    } else {
        $error = "Username tidak ditemukan";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login Sistem</title>
    <link rel="stylesheet" href="/db_peminjaman/assets/css/gaya.css">
</head>
<body>

<div class="card" style="width:360px; margin:60px auto;">
    <h2>Login Sistem</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Masuk</button>
    </form>
</div>

</body>
</html>
