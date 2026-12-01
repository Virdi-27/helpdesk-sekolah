<?php

require_once __DIR__ . '/../includes/functions.php';

requireRole('kepala_sarpras');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('kategori.php');
}

verifyCsrf();

$id = (int) ($_POST['id'] ?? 0);

if ($id < 1) {
    flash('ID kategori tidak valid.', 'error');
    redirect('kategori.php');
}

$s = mysqli_prepare(
    $conn,
    'DELETE FROM kategori_fasilitas
     WHERE id_kategori=?'
);

mysqli_stmt_bind_param($s, 'i', $id);

if (
    mysqli_stmt_execute($s) &&
    mysqli_stmt_affected_rows($s) > 0
) {
    flash('Kategori berhasil dihapus.');
} else {
    flash(
        'Kategori tidak dapat dihapus karena tidak ditemukan atau masih digunakan oleh tiket.',
        'error'
    );
}

redirect('kategori.php');
