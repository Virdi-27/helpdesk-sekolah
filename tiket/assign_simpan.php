<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('kepala_sarpras');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('daftar.php');
}

verifyCsrf();

$id = (int)($_POST['id_tiket'] ?? 0);
$tech = (int)($_POST['teknisi_id'] ?? 0);

$check = mysqli_prepare(
    $conn,
    "SELECT id_user FROM users WHERE id_user=? AND role='teknisi'"
);
mysqli_stmt_bind_param($check, 'i', $tech);
mysqli_stmt_execute($check);

if (!mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
    flash('Teknisi tidak valid.', 'error');
    redirect('daftar.php');
}

mysqli_begin_transaction($conn);

$oldS = mysqli_prepare(
    $conn,
    'SELECT status,teknisi_id FROM tiket WHERE id_tiket=? FOR UPDATE'
);
mysqli_stmt_bind_param($oldS, 'i', $id);
mysqli_stmt_execute($oldS);

$ticket = mysqli_fetch_assoc(mysqli_stmt_get_result($oldS));
$ok = (bool)$ticket;

if ($ok && in_array($ticket['status'], ['Selesai', 'Ditolak'], true)) {
    $ok = false;
}

if ($ok) {
    $oldStatus = $ticket['status'];
    $newStatus = $oldStatus === 'Menunggu' ? 'Diproses' : $oldStatus;

    $up = mysqli_prepare(
        $conn,
        'UPDATE tiket SET teknisi_id=?,status=? WHERE id_tiket=?'
    );
    mysqli_stmt_bind_param($up, 'isi', $tech, $newStatus, $id);
    $ok = mysqli_stmt_execute($up);

    if ($ok) {
        $note = 'Teknisi ditugaskan atau diperbarui oleh Kepala Sarpras';

        $h = mysqli_prepare(
            $conn,
            'INSERT INTO riwayat_tiket(id_tiket,id_user,status_sebelumnya,status_baru,catatan) VALUES(?,?,?,?,?)'
        );
        mysqli_stmt_bind_param(
            $h,
            'iisss',
            $id,
            $_SESSION['id_user'],
            $oldStatus,
            $newStatus,
            $note
        );
        $ok = mysqli_stmt_execute($h);
    }
}

if ($ok) {
    mysqli_commit($conn);
    flash('Teknisi berhasil ditugaskan.');
} else {
    mysqli_rollback($conn);
    flash('Tiket tidak ditemukan, sudah ditutup, atau penugasan gagal.', 'error');
}

redirect('daftar.php');
