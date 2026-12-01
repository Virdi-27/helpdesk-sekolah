<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('teknisi');

$id = (int)($_GET['id'] ?? 0);

$s = mysqli_prepare(
    $conn,
    "SELECT id_tiket,judul,status FROM tiket
    WHERE id_tiket=? AND teknisi_id=?"
);
mysqli_stmt_bind_param($s, 'ii', $id, $_SESSION['id_user']);
mysqli_stmt_execute($s);

$t = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if (!$t || !in_array($t['status'], ['Menunggu', 'Diproses'], true)) {
    flash('Tiket bukan tugas aktif kamu atau sudah ditutup.', 'error');
    redirect('daftar.php');
}

pageStart('Update Status');
?>

<div class="card">
    <h2>Update Status Tiket</h2>

    <p><?= e($t['judul']) ?></p>
    <p>Status sekarang: <b><?= e($t['status']) ?></b></p>

    <form method="post" action="status_simpan.php">
        <?= csrfField() ?>

        <input type="hidden" name="id_tiket" value="<?= $id ?>">

        <label>Status baru</label>
        <select name="status" required>
            <option value="Diproses">Diproses</option>
            <option value="Selesai">Selesai</option>
            <option value="Ditolak">Ditolak</option>
        </select>

        <label>Catatan pengerjaan</label>
        <textarea name="catatan" required rows="4" maxlength="2000"></textarea>

        <button>Simpan Status</button>
        <a class="button light" href="daftar.php">Batal</a>
    </form>
</div>

<?php pageEnd(); ?>