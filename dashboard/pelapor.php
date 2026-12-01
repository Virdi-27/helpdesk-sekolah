<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/koneksi.php';

requireRole('pelapor');

$s = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) total
     FROM tiket
     WHERE pelapor_id=?"
);

mysqli_stmt_bind_param($s, 'i', $_SESSION['id_user']);
mysqli_stmt_execute($s);

$count = mysqli_fetch_assoc(
    mysqli_stmt_get_result($s)
)['total'];

pageStart('Dashboard Pelapor');

?>

<div class="grid">

    <div class="card">
        <h2>Dashboard Pelapor</h2>

        <p>Selamat datang, <?= e($_SESSION['nama']) ?>.</p>

        <div class="stat"><?= $count ?></div>

        Total pengaduan kamu
    </div>

    <div class="card">
        <h3>Buat Pengaduan</h3>

        <p>Laporkan kerusakan fasilitas sekolah.</p>

        <a class="button" href="../tiket/buat.php">
            + Buat Tiket
        </a>
    </div>

    <div class="card">
        <h3>Pengaduan Saya</h3>

        <p>Lihat status dan riwayat pengaduan.</p>

        <a class="button" href="../tiket/daftar.php">
            Lihat Tiket
        </a>
    </div>

</div>

<?php pageEnd(); ?>