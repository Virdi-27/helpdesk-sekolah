<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void
{
    if (empty($_SESSION['id_user']) || empty($_SESSION['role'])) {
        header('Location: ../auth/login.php');
        exit;
    }
}

function requireRole($role): void
{
    requireLogin();

    $allowed = (array) $role;

    if (!in_array($_SESSION['role'], $allowed, true)) {
        http_response_code(403);

        exit('403 - Akses ditolak. Anda tidak memiliki hak untuk membuka halaman ini.');
    }
}
