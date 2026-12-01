<?php

session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}

if ($_SESSION['role'] == 'pelapor') {
    header("Location: dashboard/pelapor.php");
} elseif ($_SESSION['role'] == 'teknisi') {
    header("Location: dashboard/teknisi.php");
} elseif ($_SESSION['role'] == 'kepala_sarpras') {
    header("Location: dashboard/kepala_sarpras.php");
} else {
    session_destroy();
    header("Location: auth/login.php");
}

exit;
