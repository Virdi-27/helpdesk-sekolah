<?php

require_once __DIR__ . '/../includes/functions.php';

requireRole('kepala_sarpras');

$perPage = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$total = (int) mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        'SELECT COUNT(*) total FROM kategori_fasilitas'
    )
)['total'];

$pages = max(1, (int) ceil($total / $perPage));

$stmt = mysqli_prepare(
    $conn,
    'SELECT *
     FROM kategori_fasilitas
     ORDER BY id_kategori DESC
     LIMIT ? OFFSET ?'
);

mysqli_stmt_bind_param($stmt, 'ii', $perPage, $offset);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

pageStart('Master Data Kategori');

?>

<div class="card">

    <h2>Master Data Kategori Fasilitas</h2>

    <p class="muted">
        Kelola kategori kerusakan fasilitas sekolah.
    </p>

    <a class="button" href="kategori_form.php">
        + Tambah Kategori
    </a>

    <a class="button light" href="../dashboard/kepala_sarpras.php">
        Dashboard
    </a>

</div>

<div class="card">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($result) === 0): ?>

                    <tr>
                        <td colspan="4">Belum ada kategori.</td>
                    </tr>

                <?php endif; ?>

                <?php while ($r = mysqli_fetch_assoc($result)): ?>

                    <tr>

                        <td><?= (int) $r['id_kategori'] ?></td>

                        <td><?= e($r['nama_kategori']) ?></td>

                        <td><?= e($r['deskripsi']) ?></td>

                        <td class="actions">

                            <a
                                class="button light"
                                href="kategori_form.php?id=<?= (int) $r['id_kategori'] ?>">
                                Edit
                            </a>

                            <form method="post" action="kategori_hapus.php">

                                <?= csrfField() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $r['id_kategori'] ?>">

                                <button class="button danger">
                                    Hapus
                                </button>

                            </form>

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
                href="?page=<?= $i ?>">
                <?= $i ?>
            </a>

        <?php endfor; ?>

    </div>

</div>

<?php pageEnd(); ?>