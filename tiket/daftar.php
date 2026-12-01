<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$role = $_SESSION['role'];
$uid = (int)$_SESSION['id_user'];
$q = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$kategori = (int)($_GET['kategori'] ?? 0);
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

$allowedStatus = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

if (!in_array($status, $allowedStatus, true)) {
    $status = '';
}

$where = [];
$params = [];
$types = '';

if ($role === 'pelapor') {
    $where[] = 't.pelapor_id=?';
    $types .= 'i';
    $params[] = $uid;
} elseif ($role === 'teknisi') {
    $where[] = 't.teknisi_id=?';
    $types .= 'i';
    $params[] = $uid;
}

if ($q !== '') {
    $where[] = '(t.judul LIKE ? OR p.nama LIKE ? OR t.lokasi LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}

if ($status !== '') {
    $where[] = 't.status=?';
    $types .= 's';
    $params[] = $status;
}

if ($kategori > 0) {
    $where[] = 't.id_kategori=?';
    $types .= 'i';
    $params[] = $kategori;
}

if (validDate($from)) {
    $where[] = 'DATE(t.created_at)>=?';
    $types .= 's';
    $params[] = $from;
} else {
    $from = '';
}

if (validDate($to)) {
    $where[] = 'DATE(t.created_at)<=?';
    $types .= 's';
    $params[] = $to;
} else {
    $to = '';
}

$base = " FROM tiket t
    INNER JOIN users p ON t.pelapor_id=p.id_user
    LEFT JOIN users te ON t.teknisi_id=te.id_user
    INNER JOIN kategori_fasilitas k ON t.id_kategori=k.id_kategori";

$clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = mysqli_prepare(
    $conn,
    'SELECT COUNT(*) total' . $base . $clause
);
bindDynamic($count, $types, $params);
mysqli_stmt_execute($count);

$total = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($count))['total'];

$perPage = 10;
$pages = max(1, (int)ceil($total / $perPage));
$page = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT t.id_tiket,t.judul,t.lokasi,t.status,t.created_at,
    p.nama pelapor,te.nama teknisi,k.nama_kategori'
    . $base . $clause
    . ' ORDER BY t.created_at DESC LIMIT ? OFFSET ?';

$s = mysqli_prepare($conn, $sql);
$types2 = $types . 'ii';
$params2 = $params;
$params2[] = $perPage;
$params2[] = $offset;

bindDynamic($s, $types2, $params2);
mysqli_stmt_execute($s);

$rows = mysqli_stmt_get_result($s);
$cats = getCategories($conn);

pageStart('Daftar Tiket');
?>

<div class="card">
    <h2>Daftar Tiket Pengaduan</h2>

    <form method="get" class="filter-form">
        <div>
            <label>Pencarian</label>
            <input
                name="q"
                value="<?= e($q) ?>"
                placeholder="Judul, pelapor, atau lokasi">
        </div>

        <div>
            <label>Status</label>
            <select name="status">
                <option value="">Semua status</option>
                <?php foreach ($allowedStatus as $st): ?>
                    <option
                        value="<?= e($st) ?>"
                        <?= $status === $st ? 'selected' : '' ?>>
                        <?= e($st) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Kategori</label>
            <select name="kategori">
                <option value="0">Semua kategori</option>
                <?php foreach ($cats as $c): ?>
                    <option
                        value="<?= (int)$c['id_kategori'] ?>"
                        <?= $kategori === (int)$c['id_kategori'] ? 'selected' : '' ?>>
                        <?= e($c['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Dari tanggal</label>
            <input type="date" name="from" value="<?= e($from) ?>">
        </div>

        <div>
            <label>Sampai tanggal</label>
            <input type="date" name="to" value="<?= e($to) ?>">
        </div>

        <div class="filter-actions">
            <button type="submit">Terapkan Filter</button>
            <a class="button light" href="daftar.php">Reset</a>
        </div>
    </form>

    <p class="muted">Ditemukan <?= $total ?> tiket.</p>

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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($rows) === 0): ?>
                    <tr>
                        <td colspan="8">Tidak ada tiket yang sesuai.</td>
                    </tr>
                <?php endif; ?>

                <?php while ($r = mysqli_fetch_assoc($rows)): ?>
                    <tr>
                        <td><?= (int)$r['id_tiket'] ?></td>
                        <td><?= e($r['judul']) ?></td>
                        <td><?= e($r['pelapor']) ?></td>
                        <td><?= e($r['nama_kategori']) ?></td>
                        <td><?= e($r['teknisi'] ?? 'Belum ditugaskan') ?></td>
                        <td>
                            <span class="badge <?= statusClass($r['status']) ?>">
                                <?= e($r['status']) ?>
                            </span>
                        </td>
                        <td><?= e($r['created_at']) ?></td>
                        <td class="actions">
                            <a
                                class="button light"
                                href="detail.php?id=<?= (int)$r['id_tiket'] ?>">
                                Detail
                            </a>

                            <?php if ($role === 'kepala_sarpras'): ?>
                                <a
                                    class="button"
                                    href="assign.php?id=<?= (int)$r['id_tiket'] ?>">
                                    Tugaskan
                                </a>
                            <?php elseif ($role === 'teknisi' && in_array($r['status'], ['Menunggu', 'Diproses'], true)): ?>
                                <a
                                    class="button"
                                    href="status.php?id=<?= (int)$r['id_tiket'] ?>">
                                    Update Status
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a
                class="<?= $i === $page ? 'active' : '' ?>"
                href="?<?= e(http_build_query(array_merge($_GET, ['page' => $i]))) ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

    <p>
        <a class="button light" href="../dashboard/<?= e($role) ?>.php">
            Dashboard
        </a>
    </p>
</div>

<?php pageEnd(); ?>