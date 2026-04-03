<?php
require_once __DIR__ . '/config/database.php';

$msg = '';
if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Mahasiswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(to bottom right, #b3e5fc, #e1f5fe);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 0;
        }

        .box {
            width: 420px;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #0277bd;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #01579b;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 10px;
            border: 1px solid #90caf9;
            background: #e3f2fd;
            outline: none;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            border-color: #0288d1;
            background: #ffffff;
            box-shadow: 0 0 4px rgba(2,136,209,0.4);
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background: #0288d1;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0277bd;
        }

        a {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #01579b;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .msg {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            background: #ffebee;
            color: #c62828;
            margin-bottom: 10px;
        }

        .ok {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            background: #e8f5e9;
            color: #2e7d32;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
<div class="box">
    <h2>Daftar Akun Mahasiswa</h2>

    <?php if ($msg): ?>
        <p class="<?= strpos($msg, 'berhasil') !== false ? 'ok' : 'msg' ?>">
            <?= htmlspecialchars($msg) ?>
        </p>
    <?php endif; ?>

    <form method="post" action="proses_register.php">

        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Program Studi</label>
        <input type="text" name="prodi" required>

        <label>Angkatan</label>
        <input type="text" name="angkatan" required>

        <label>No Telepon</label>
        <input type="text" name="no_telepon" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Alamat</label>
        <textarea name="alamat" rows="2"></textarea>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Daftar Akun</button>
    </form>

    <a href="index.php">Kembali ke Menu Utama</a>
</div>
</body>
</html>
