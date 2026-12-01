<?php

require_once __DIR__ . '/../includes/functions.php';

requireRole('kepala_sarpras');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('kategori.php');
}

verifyCsrf();

$id = (int) ($_POST['id'] ?? 0);
$nama = trim($_POST['nama_kategori'] ?? '');
$desc = trim($_POST['deskripsi'] ?? '');

if ($nama === '' || mb_strlen($nama) > 100) {
    flash(
        'Nama kategori wajib diisi dan maksimal 100 karakter.',
        'error'
    );

    redirect(
        $id
            ? 'kategori_form.php?id=' . $id
            : 'kategori_form.php'
    );
}

if ($id) {

    $s = mysqli_prepare(
        $conn,
        'UPDATE kategori_fasilitas
         SET nama_kategori=?, deskripsi=?
         WHERE id_kategori=?'
    );

    mysqli_stmt_bind_param($s, 'ssi', $nama, $desc, $id);
} else {

    $s = mysqli_prepare(
        $conn,
        'INSERT INTO kategori_fasilitas(nama_kategori,deskripsi)
         VALUES(?,?)'
    );

    mysqli_stmt_bind_param($s, 'ss', $nama, $desc);
}

if (mysqli_stmt_execute($s)) {
    flash('Data kategori berhasil disimpan.');
} else {
    flash(
        'Gagal menyimpan kategori. Periksa apakah nama kategori sudah digunakan.',
        'error'
    );
}

redirect('kategori.php');
