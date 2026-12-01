<?php

require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['id_user'])) {
    redirect('../index.php');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar Akun - Helpdesk Sekolah</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <main class="container">

        <div class="card">

            <h2>Daftar Akun Pelapor</h2>

            <p>Buat akun untuk melaporkan kerusakan fasilitas sekolah.</p>

            <?php showFlash(); ?>

            <form method="post" action="register_proses.php">

                <?= csrfField() ?>

                <label>Nama Lengkap</label>
                <input type="text" name="nama" maxlength="100" required>

                <label>Username</label>
                <input type="text" name="username" maxlength="50" required>

                <label>Password</label>
                <input type="password" name="password" minlength="8" required>

                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi" minlength="8" required>

                <button type="submit">Daftar Sekarang</button>

            </form>

            <p>
                Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>

        </div>

    </main>

</body>

</html>