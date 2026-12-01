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

if ($from !== '' && $to !== '' && $from > $to) {
    http_response_code(400);
    exit('Rentang tanggal tidak valid.');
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

$clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT t.id_tiket,t.judul,t.lokasi,t.status,t.created_at,
    p.nama pelapor,k.nama_kategori,te.nama teknisi
    FROM tiket t
    INNER JOIN users p ON t.pelapor_id=p.id_user
    INNER JOIN kategori_fasilitas k ON t.id_kategori=k.id_kategori
    LEFT JOIN users te ON t.teknisi_id=te.id_user"
    . $clause
    . ' ORDER BY t.created_at DESC';

$s = mysqli_prepare($conn, $sql);
bindDynamic($s, $types, $params);
mysqli_stmt_execute($s);

$rows = mysqli_stmt_get_result($s);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cetak Laporan Helpdesk</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <main class="container print-area">
        <div class="card">
            <h2>Laporan Pengaduan Helpdesk Sekolah</h2>

            <p>
                Periode:
                <?= e($from ?: 'Awal data') ?>
                s.d.
                <?= e($to ?: 'Sekarang') ?>
            </p>

            <p>Dicetak: <?= date('d-m-Y H:i') ?></p>

            <p class="no-print">
                Gunakan Ctrl + P atau menu Print pada browser untuk mencetak laporan.
            </p>

            <a class="button light no-print" href="index.php">
                Kembali
            </a>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Teknisi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($rows) === 0): ?>
                            <tr>
                                <td colspan="8">Tidak ada data.</td>
                            </tr>
                        <?php endif; ?>

                        <?php while ($r = mysqli_fetch_assoc($rows)): ?>
                            <tr>
                                <td><?= (int)$r['id_tiket'] ?></td>
                                <td><?= e($r['judul']) ?></td>
                                <td><?= e($r['pelapor']) ?></td>
                                <td><?= e($r['nama_kategori']) ?></td>
                                <td><?= e($r['lokasi']) ?></td>
                                <td><?= e($r['teknisi'] ?? 'Belum ditugaskan') ?></td>
                                <td><?= e($r['status']) ?></td>
                                <td><?= e($r['created_at']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>