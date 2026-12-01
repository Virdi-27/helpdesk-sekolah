<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teknisi');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('daftar.php');
}

verifyCsrf();

$id = (int)($_POST['id_tiket'] ?? 0);
$new = $_POST['status'] ?? '';
$note = trim($_POST['catatan'] ?? '');

$allowed = ['Diproses', 'Selesai', 'Ditolak'];

if (!in_array($new, $allowed, true) || $note === '' || mb_strlen($note) > 2000) {
    flash('Status atau catatan tidak valid.', 'error');
    redirect('status.php?id=' . $id);
}

mysqli_begin_transaction($conn);

$s = mysqli_prepare(
    $conn,
    'SELECT status FROM tiket WHERE id_tiket=? AND teknisi_id=? FOR UPDATE'
);
mysqli_stmt_bind_param($s, 'ii', $id, $_SESSION['id_user']);
mysqli_stmt_execute($s);

$t = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
$ok = (bool)$t;

if ($ok && !in_array($t['status'], ['Menunggu', 'Diproses'], true)) {
    $ok = false;
}

if ($ok) {
    $old = $t['status'];

    $u = mysqli_prepare(
        $conn,
        'UPDATE tiket SET status=? WHERE id_tiket=? AND teknisi_id=?'
    );
    mysqli_stmt_bind_param($u, 'sii', $new, $id, $_SESSION['id_user']);
    $ok = mysqli_stmt_execute($u);

    if ($ok) {
        $h = mysqli_prepare(
            $conn,
            'INSERT INTO riwayat_tiket(id_tiket,id_user,status_sebelumnya,status_baru,catatan)
            VALUES(?,?,?,?,?)'
        );
        mysqli_stmt_bind_param(
            $h,
            'iisss',
            $id,
            $_SESSION['id_user'],
            $old,
            $new,
            $note
        );
        $ok = mysqli_stmt_execute($h);
    }
}

if ($ok) {
    mysqli_commit($conn);
    flash('Status tiket berhasil diperbarui.');
} else {
    mysqli_rollback($conn);
    flash(
        'Perubahan ditolak. Tiket tidak ditemukan, bukan tugas kamu, atau sudah ditutup.',
        'error'
    );
}

redirect('daftar.php');
