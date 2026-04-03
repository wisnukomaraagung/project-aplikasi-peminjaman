<?php
// helpers.php
session_start();
require_once __DIR__ . '/config/database.php';

function is_logged() {
    return isset($_SESSION['user']);
}

function require_login() {
    if (!is_logged()) {
        header("Location: /db_peminjaman/auth/login.php");
        exit;
    }
}

function require_role($role) {
    require_login();
    if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== $role) {
        header("Location: /db_peminjaman/auth/login.php");
        exit;
    }
}
