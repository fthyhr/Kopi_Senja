<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cek_login() {
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        header("Location: login.php?error=" . urlencode("Silakan login terlebih dahulu."));
        exit;
    }
}

function cek_role($allowed_roles) {
    cek_login();
    if (!in_array($_SESSION['role'], (array) $allowed_roles, true)) {
        header("Location: index.php?error=" . urlencode("Akses ditolak untuk peran Anda."));
        exit;
    }
}

function label_role($role) {
    switch ($role) {
        case 'owner':
            return 'Owner';
        case 'admin':
            return 'Admin';
        case 'kasir':
            return 'Kasir';
        default:
            return ucfirst((string) $role);
    }
}