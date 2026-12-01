<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('pelapor');

$cats = getCategories($conn);

pageStart('Buat Tiket');
?>

<div class="card">
    <h2>Buat Pengaduan Fasilitas</h2>

    <form method="post" action="simpan.php" enctype="multipart/form-data">
        <?= csrfField() ?>

        <label>Judul pengaduan</label>
        <input name="judul" maxlength="150" required>

        <label>Kategori fasilitas</label>
        <select name="id_kategori" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['id_kategori'] ?>">
                    <?= e($c['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Deskripsi kerusakan</label>
        <textarea name="deskripsi" rows="5" required></textarea>

        <label>Lokasi</label>
        <input
            name="lokasi"
            maxlength="150"
            required
            placeholder="Contoh: Lab Komputer 1">

        <label>Foto bukti (opsional, JPG/PNG/WebP, maksimal 2 MB)</label>
        <input
            type="file"
            name="foto"
            accept="image/jpeg,image/png,image/webp">

        <button>Kirim Pengaduan</button>
        <a class="button light" href="../dashboard/pelapor.php">Kembali</a>
    </form>
</div>

<?php pageEnd(); ?>