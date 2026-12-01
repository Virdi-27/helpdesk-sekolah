<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('pelapor');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('buat.php');
}

verifyCsrf();

$judul = trim($_POST['judul'] ?? '');
$desc = trim($_POST['deskripsi'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$cat = (int)($_POST['id_kategori'] ?? 0);

if (
    $judul === ''
    || $desc === ''
    || $lokasi === ''
    || $cat < 1
    || mb_strlen($judul) > 150
    || mb_strlen($lokasi) > 150
) {
    flash('Semua data wajib diisi dengan benar.', 'error');
    redirect('buat.php');
}

$c = mysqli_prepare(
    $conn,
    'SELECT id_kategori FROM kategori_fasilitas WHERE id_kategori=?'
);
mysqli_stmt_bind_param($c, 'i', $cat);
mysqli_stmt_execute($c);

if (!mysqli_fetch_assoc(mysqli_stmt_get_result($c))) {
    flash('Kategori tidak valid.', 'error');
    redirect('buat.php');
}

$foto = null;
$uploadDir = __DIR__ . '/../uploads/tiket/';

if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['foto'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        flash('Upload foto gagal.', 'error');
        redirect('buat.php');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        flash('Ukuran foto maksimal 2 MB.', 'error');
        redirect('buat.php');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        flash('File upload tidak valid.', 'error');
        redirect('buat.php');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($types[$mime]) || !@getimagesize($file['tmp_name'])) {
        flash('Format foto harus JPG, PNG, atau WebP.', 'error');
        redirect('buat.php');
    }

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        flash('Folder upload tidak dapat dibuat.', 'error');
        redirect('buat.php');
    }

    $foto = bin2hex(random_bytes(16)) . '.' . $types[$mime];

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $foto)) {
        flash('Foto gagal disimpan.', 'error');
        redirect('buat.php');
    }
}

mysqli_begin_transaction($conn);

$s = mysqli_prepare(
    $conn,
    "INSERT INTO tiket(pelapor_id,id_kategori,judul,deskripsi,lokasi,foto,status)
    VALUES(?,?,?,?,?,?,'Menunggu')"
);

mysqli_stmt_bind_param(
    $s,
    'iissss',
    $_SESSION['id_user'],
    $cat,
    $judul,
    $desc,
    $lokasi,
    $foto
);

$ok = mysqli_stmt_execute($s);

if ($ok) {
    $tid = mysqli_insert_id($conn);

    $h = mysqli_prepare(
        $conn,
        "INSERT INTO riwayat_tiket(id_tiket,id_user,status_sebelumnya,status_baru,catatan)
        VALUES(?,?,NULL,'Menunggu','Tiket dibuat oleh pelapor')"
    );

    mysqli_stmt_bind_param($h, 'ii', $tid, $_SESSION['id_user']);
    $ok = mysqli_stmt_execute($h);
}

if ($ok) {
    mysqli_commit($conn);
    flash('Pengaduan berhasil dikirim.');
    redirect('../dashboard/pelapor.php');
}

mysqli_rollback($conn);

if ($foto && is_file($uploadDir . $foto)) {
    unlink($uploadDir . $foto);
}

flash('Gagal membuat tiket. Silakan coba kembali.', 'error');
redirect('buat.php');
