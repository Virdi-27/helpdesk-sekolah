<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);

$sql = "SELECT t.*,p.nama pelapor,k.nama_kategori,te.nama teknisi
    FROM tiket t
    INNER JOIN users p ON t.pelapor_id=p.id_user
    INNER JOIN kategori_fasilitas k ON t.id_kategori=k.id_kategori
    LEFT JOIN users te ON t.teknisi_id=te.id_user
    WHERE t.id_tiket=?";

$s = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);

$t = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

$role = $_SESSION['role'];
$uid = (int)$_SESSION['id_user'];

$allowed = $t !== null && (
    $role === 'kepala_sarpras'
    || ($role === 'pelapor' && (int)$t['pelapor_id'] === $uid)
    || ($role === 'teknisi' && (int)$t['teknisi_id'] === $uid)
);

if (!$allowed) {
    http_response_code(404);
    exit('Tiket tidak ditemukan atau akses ditolak.');
}

$h = mysqli_prepare(
    $conn,
    'SELECT r.*,u.nama FROM riwayat_tiket r
    INNER JOIN users u ON r.id_user=u.id_user
    WHERE r.id_tiket=? ORDER BY r.created_at DESC'
);
mysqli_stmt_bind_param($h, 'i', $id);
mysqli_stmt_execute($h);

$hist = mysqli_stmt_get_result($h);

pageStart('Detail Tiket');
?>

<div class="card">
    <h2><?= e($t['judul']) ?></h2>

    <p>
        <b>Status:</b>
        <span class="badge <?= statusClass($t['status']) ?>">
            <?= e($t['status']) ?>
        </span>
    </p>

    <p>
        <b>Pelapor:</b> <?= e($t['pelapor']) ?>
        |
        <b>Teknisi:</b> <?= e($t['teknisi'] ?? 'Belum ditugaskan') ?>
    </p>

    <p>
        <b>Kategori:</b> <?= e($t['nama_kategori']) ?>
        |
        <b>Lokasi:</b> <?= e($t['lokasi']) ?>
    </p>

    <p><b>Tanggal:</b> <?= e($t['created_at']) ?></p>

    <p><?= nl2br(e($t['deskripsi'])) ?></p>

    <?php if (!empty($t['foto'])): ?>
        <p><b>Foto bukti:</b></p>
        <a
            href="../uploads/tiket/<?= rawurlencode(basename($t['foto'])) ?>"
            target="_blank"
            rel="noopener">
            <img
                class="ticket-photo"
                src="../uploads/tiket/<?= rawurlencode(basename($t['foto'])) ?>"
                alt="Foto bukti tiket">
        </a>
    <?php else: ?>
        <p class="muted">Tidak ada foto bukti.</p>
    <?php endif; ?>

    <a class="button light" href="daftar.php">Kembali ke daftar</a>
</div>

<div class="card">
    <h3>Riwayat Perubahan Status</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Oleh</th>
                    <th>Perubahan</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hist) === 0): ?>
                    <tr>
                        <td colspan="4">Belum ada riwayat.</td>
                    </tr>
                <?php endif; ?>

                <?php while ($r = mysqli_fetch_assoc($hist)): ?>
                    <tr>
                        <td><?= e($r['created_at']) ?></td>
                        <td><?= e($r['nama']) ?></td>
                        <td>
                            <?= e($r['status_sebelumnya'] ?? '-') ?>
                            →
                            <?= e($r['status_baru']) ?>
                        </td>
                        <td><?= e($r['catatan']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php pageEnd(); ?>