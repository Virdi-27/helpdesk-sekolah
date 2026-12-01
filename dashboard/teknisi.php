<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/koneksi.php';

requireRole('teknisi');

$s = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) total
     FROM tiket
     WHERE teknisi_id=?"
);

mysqli_stmt_bind_param($s, 'i', $_SESSION['id_user']);
mysqli_stmt_execute($s);

$count = mysqli_fetch_assoc(
    mysqli_stmt_get_result($s)
)['total'];

pageStart('Dashboard Teknisi');

?>

<div class="grid">

    <div class="card">
        <h2>Dashboard Teknisi</h2>

        <p>Selamat datang, <?= e($_SESSION['nama']) ?>.</p>

        <div class="stat"><?= $count ?></div>

        Tiket ditugaskan
    </div>

    <div class="card">
        <h3>Tugas Tiket</h3>

        <p>
            Lihat pengaduan yang ditugaskan
            dan perbarui status pengerjaan.
        </p>

        <a class="button" href="../tiket/daftar.php">
            Kelola Tiket
        </a>
    </div>

</div>

<?php pageEnd(); ?>