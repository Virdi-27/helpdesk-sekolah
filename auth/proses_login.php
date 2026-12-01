<?php

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

verifyCsrf();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    flash('Username dan password wajib diisi.', 'error');
    redirect('login.php');
}

$stmt = mysqli_prepare(
    $conn,
    'SELECT id_user,nama,username,password,role
     FROM users
     WHERE username=?
     LIMIT 1'
);

mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);

$user = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
);

if (!$user || !password_verify($password, $user['password'])) {
    flash('Username atau password salah.', 'error');
    redirect('login.php');
}

if (!in_array($user['role'], ['pelapor', 'teknisi', 'kepala_sarpras'], true)) {
    flash('Role akun tidak dikenali.', 'error');
    redirect('login.php');
}

session_regenerate_id(true);

$_SESSION['id_user'] = (int) $user['id_user'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['role'] = $user['role'];

if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $u = mysqli_prepare(
        $conn,
        'UPDATE users SET password=? WHERE id_user=?'
    );

    mysqli_stmt_bind_param($u, 'si', $hash, $user['id_user']);
    mysqli_stmt_execute($u);
}

redirect('../index.php');
