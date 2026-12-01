<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('kepala_sarpras');

$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

if (!validDate($from)) {
    $from = '';
}

if (!validDate($to)) {
    $to = '';
}

$where = [];
$params = [];
$types = '';

if ($from !== '') {
    $where[] = 'DATE(t.created_at)>=?';
    $types .= 's';
    $params[] = $from;
}

if ($to !== '') {
    $where[] = 'DATE(t.created_at)<=?';
    $types .= 's';
    $params[] = $to;
}

if ($from !== '' && $to !== '' && $from > $to) {
    flash('Tanggal mulai tidak boleh melewati tanggal akhir.', 'error');
    $from = '';
    $to = '';
    $where = [];
    $params = [];
    $types = '';
}

$clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$st = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) total,
    SUM(status='Menunggu') menunggu,
    SUM(status='Diproses') diproses,
    SUM(status='Selesai') selesai,
    SUM(status='Ditolak') ditolak
    FROM tiket t" . $clause
);

bindDynamic($st, $types, $params);
mysqli_stmt_execute($st);

$summary = mysqli_fetch_assoc(mysqli_stmt_get_result($st));

$techWhere = " WHERE u.role='teknisi'"
    . ($clause ? " AND " . substr($clause, 7) : "");

$sql = "SELECT u.nama nama_teknisi,
    COUNT(t.id_tiket) total_tiket,
    SUM(t.status='Selesai') tiket_selesai,
    SUM(t.status='Diproses') tiket_diproses
    FROM users u
    INNER JOIN tiket t ON t.teknisi_id=u.id_user"
    . $techWhere
    . " GROUP BY u.id_user,u.nama
    ORDER BY total_tiket DESC";

$tech = mysqli_prepare($conn, $sql);
bindDynamic($tech, $types, $params);
mysqli_stmt_execute($tech);

$techRows = mysqli_stmt_get_result($tech);

$detailSql = "SELECT t.id_tiket,t.judul,t.lokasi,t.status,t.created_at,
    p.nama pelapor,k.nama_kategori,te.nama teknisi
    FROM tiket t
    INNER JOIN users p ON t.pelapor_id=p.id_user
    INNER JOIN kategori_fasilitas k ON t.id_kategori=k.id_kategori
    LEFT JOIN users te ON t.teknisi_id=te.id_user"
    . $clause
    . " ORDER BY t.created_at DESC";

$ds = mysqli_prepare($conn, $detailSql);
bindDynamic($ds, $types, $params);
mysqli_stmt_execute($ds);

$details = mysqli_stmt_get_result($ds);

pageStart('Laporan Helpdesk');
?>

<div class="card">
    <h2>Laporan Pengaduan</h2>

    <form method="get" class="filter-form">
        <div>
            <label>Dari tanggal</label>
            <input type="date" name="from" value="<?= e($from) ?>">
        </div>

        <div>
            <label>Sampai tanggal</label>
            <input type="date" name="to" value="<?= e($to) ?>">
        </div>

        <div class="filter-actions">
            <button>Tampilkan</button>
            <a class="button light" href="index.php">Reset</a>
        </div>
    </form>

    <p>
        <a
            class="button"
            target="_blank"
            rel="noopener"
            href="cetak.php?<?= e(http_build_query(['from' => $from, 'to' => $to])) ?>">
            Cetak Laporan
        </a>

        <a class="button light" href="../dashboard/kepala_sarpras.php">
            Dashboard
        </a>
    </p>
</div>

<div class="grid">
    <div class="card">
        <h3>Total Tiket</h3>
        <div class="stat"><?= (int)($summary['total'] ?? 0) ?></div>
    </div>

    <div class="card">
        <h3>Menunggu</h3>
        <div class="stat"><?= (int)($summary['menunggu'] ?? 0) ?></div>
    </div>

    <div class="card">
        <h3>Diproses</h3>
        <div class="stat"><?= (int)($summary['diproses'] ?? 0) ?></div>
    </div>

    <div class="card">
        <h3>Selesai</h3>
        <div class="stat"><?= (int)($summary['selesai'] ?? 0) ?></div>
    </div>

    <div class="card">
        <h3>Ditolak</h3>
        <div class="stat"><?= (int)($summary['ditolak'] ?? 0) ?></div>
    </div>
</div>

<div class="card">
    <h3>Rekap Performa Teknisi</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Teknisi</th>
                    <th>Total Tiket</th>
                    <th>Selesai</th>
                    <th>Diproses</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($techRows) === 0): ?>
                    <tr>
                        <td colspan="4">Belum ada data penugasan.</td>
                    </tr>
                <?php endif; ?>

                <?php while ($r = mysqli_fetch_assoc($techRows)): ?>
                    <tr>
                        <td><?= e($r['nama_teknisi']) ?></td>
                        <td><?= (int)$r['total_tiket'] ?></td>
                        <td><?= (int)$r['tiket_selesai'] ?></td>
                        <td><?= (int)$r['tiket_diproses'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h3>Rincian Tiket</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Teknisi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($details) === 0): ?>
                    <tr>
                        <td colspan="7">
                            Tidak ada data pada rentang tanggal tersebut.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php while ($r = mysqli_fetch_assoc($details)): ?>
                    <tr>
                        <td><?= (int)$r['id_tiket'] ?></td>
                        <td><?= e($r['judul']) ?></td>
                        <td><?= e($r['pelapor']) ?></td>
                        <td><?= e($r['nama_kategori']) ?></td>
                        <td><?= e($r['teknisi'] ?? 'Belum ditugaskan') ?></td>
                        <td><?= e($r['status']) ?></td>
                        <td><?= e($r['created_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php pageEnd(); ?>