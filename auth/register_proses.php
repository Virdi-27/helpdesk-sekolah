<?php

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('register.php');
}

verifyCsrf();

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

if (
    $nama === '' ||
    $username === '' ||
    $password === '' ||
    $konfirmasi === ''
) {
    flash('Semua data wajib diisi.', 'error');
    redirect('register.php');
}

if (
    mb_strlen($nama) > 100 ||
    !preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)
) {
    flash('Nama atau format username tidak valid.', 'error');
    redirect('register.php');
}

if (strlen($password) < 8) {
    flash('Password minimal 8 karakter.', 'error');
    redirect('register.php');
}

if ($password !== $konfirmasi) {
    flash('Konfirmasi password tidak cocok.', 'error');
    redirect('register.php');
}

$cek = mysqli_prepare(
    $conn,
    'SELECT id_user FROM users WHERE username=?'
);

mysqli_stmt_bind_param($cek, 's', $username);
mysqli_stmt_execute($cek);

if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
    flash('Username sudah digunakan.', 'error');
    redirect('register.php');
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$s = mysqli_prepare(
    $conn,
    "INSERT INTO users(nama,username,password,role)
     VALUES(?,?,?,'pelapor')"
);

mysqli_stmt_bind_param($s, 'sss', $nama, $username, $hash);

if (mysqli_stmt_execute($s)) {
    flash('Pendaftaran berhasil. Silakan login.');
} else {
    flash('Pendaftaran gagal. Silakan coba lagi.', 'error');
}

redirect('login.php');
