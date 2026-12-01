<?php

require_once __DIR__ . '/../includes/functions.php';

requireRole('kepala_sarpras');

$summary = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT
            COUNT(*) total,
            SUM(status='Menunggu') menunggu,
            SUM(status='Diproses') diproses,
            SUM(status='Selesai') selesai,
            SUM(status='Ditolak') ditolak
         FROM tiket"
    )
);

$cats = (int) mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        'SELECT COUNT(*) total FROM kategori_fasilitas'
    )
)['total'];

pageStart('Dashboard Kepala Sarpras');

?>

<div class="grid">

    <div class="card">
        <h2>Dashboard Kepala Sarpras</h2>

        <p>Selamat datang, <?= e($_SESSION['nama']) ?>.</p>

        <div class="stat">
            <?= (int) $summary['total'] ?>
        </div>

        Total tiket
    </div>

    <div class="card">
        <h3>Menunggu</h3>

        <div class="stat">
            <?= (int) $summary['menunggu'] ?>
        </div>
    </div>

    <div class="card">
        <h3>Diproses</h3>

        <div class="stat">
            <?= (int) $summary['diproses'] ?>
        </div>
    </div>

    <div class="card">
        <h3>Selesai</h3>

        <div class="stat">
            <?= (int) $summary['selesai'] ?>
        </div>
    </div>

    <div class="card">
        <h3>Ditolak</h3>

        <div class="stat">
            <?= (int) $summary['ditolak'] ?>
        </div>
    </div>

    <div class="card">
        <h3>Master Kategori</h3>

        <div class="stat"><?= $cats ?></div>

        <a class="button" href="../master/kategori.php">
            Kelola Kategori
        </a>
    </div>

    <div class="card">
        <h3>Manajemen Tiket</h3>

        <p>Pantau tiket dan tugaskan teknisi.</p>

        <a class="button" href="../tiket/daftar.php">
            Kelola Tiket
        </a>
    </div>

    <div class="card">
        <h3>Laporan</h3>

        <p>Lihat rekap pengaduan dan performa teknisi.</p>

        <a class="button" href="../laporan/index.php">
            Lihat Laporan
        </a>
    </div>

</div>

<?php pageEnd(); ?>