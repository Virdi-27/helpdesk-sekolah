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

    <title>Login Helpdesk Sekolah</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <main class="container">

        <div class="card">

            <h2>Login Helpdesk Sekolah</h2>

            <p>Silakan login untuk mengakses layanan Helpdesk Sekolah.</p>

            <?php showFlash(); ?>

            <form action="proses_login.php" method="POST">

                <?= csrfField() ?>

                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    maxlength="50"
                    required
                    autocomplete="username">

                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password">

                <button type="submit">Login</button>

            </form>

            <p>
                Belum punya akun?
                <a href="register.php">Daftar sekarang</a>
            </p>

        </div>

    </main>

</body>

</html>