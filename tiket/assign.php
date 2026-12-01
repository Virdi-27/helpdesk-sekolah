<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('kepala_sarpras');

$id = (int)($_GET['id'] ?? 0);

$s = mysqli_prepare(
    $conn,
    'SELECT id_tiket,judul,teknisi_id,status FROM tiket WHERE id_tiket=?'
);
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$t = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if (!$t) {
    flash('Tiket tidak ditemukan.', 'error');
    redirect('daftar.php');
}

$tech = mysqli_query(
    $conn,
    "SELECT id_user,nama FROM users WHERE role='teknisi' ORDER BY nama"
);

pageStart('Penugasan Teknisi');
?>

<div class="card">
    <h2>Tugaskan Teknisi</h2>
    <p><?= e($t['judul']) ?></p>
    <p>
        Status:
        <span class="badge <?= statusClass($t['status']) ?>">
            <?= e($t['status']) ?>
        </span>
    </p>

    <form method="post" action="assign_simpan.php">
        <?= csrfField() ?>
        <input type="hidden" name="id_tiket" value="<?= $id ?>">

        <label>Pilih teknisi</label>
        <select name="teknisi_id" required>
            <option value="">Pilih teknisi</option>
            <?php while ($u = mysqli_fetch_assoc($tech)): ?>
                <option
                    value="<?= (int)$u['id_user'] ?>"
                    <?= (int)$t['teknisi_id'] === (int)$u['id_user'] ? 'selected' : '' ?>>
                    <?= e($u['nama']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button>Simpan Penugasan</button>
        <a class="button light" href="daftar.php">Batal</a>
    </form>
</div>

<?php pageEnd(); ?>