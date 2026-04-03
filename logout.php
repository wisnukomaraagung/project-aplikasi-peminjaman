<?php
// auth/logout.php
session_start();
session_unset();
session_destroy();
header("Location: /db_peminjaman/auth/login.php");
exit;
