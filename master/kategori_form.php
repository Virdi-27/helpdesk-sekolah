<?php

require_once __DIR__ . '/../includes/functions.php';

requireRole('kepala_sarpras');

$id = (int) ($_GET['id'] ?? 0);

$data = [
    'nama_kategori' => '',
    'deskripsi' => ''
];

if ($id) {

    $s = mysqli_prepare(
        $conn,
        'SELECT *
         FROM kategori_fasilitas
         WHERE id_kategori=?'
    );

    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);

    $data = mysqli_fetch_assoc(
        mysqli_stmt_get_result($s)
    );

    if (!$data) {
        flash('Kategori tidak ditemukan.', 'error');
        redirect('kategori.php');
    }
}

pageStart('Form Kategori');

?>

<div class="card">

    <h2><?= $id ? 'Edit' : 'Tambah' ?> Kategori</h2>

    <form method="post" action="kategori_simpan.php">

        <?= csrfField() ?>

        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Nama kategori</label>

        <input
            name="nama_kategori"
            maxlength="100"
            required
            value="<?= e($data['nama_kategori']) ?>">

        <label>Deskripsi</label>

        <textarea name="deskripsi" rows="4"><?= e($data['deskripsi']) ?></textarea>

        <button>Simpan</button>

        <a class="button light" href="kategori.php">
            Batal
        </a>

    </form>

</div>

<?php pageEnd(); ?>