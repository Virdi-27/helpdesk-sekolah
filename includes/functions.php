<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/auth_guard.php';

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($url): void
{
    header('Location: ' . $url);
    exit;
}

function flash($message, $type = 'success'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function showFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);

        $type = $f['type'] === 'error' ? 'error' : 'success';

        echo '<div class="alert ' . $type . '">' . e($f['message']) . '</div>';
    }

    if (!empty($_SESSION['pesan'])) {
        echo '<div class="alert error">' . e($_SESSION['pesan']) . '</div>';

        unset($_SESSION['pesan']);
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';

    if (
        !is_string($sent) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $sent)
    ) {
        http_response_code(419);

        exit('Permintaan tidak valid atau token keamanan kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

function pageStart($title): void
{
    echo '<!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>' . e($title) . '</title>
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
        <main class="container">
            <header>
                <div>
                    <h1>Helpdesk Sekolah</h1>
                    <p>' . e($_SESSION['nama'] ?? '') . ' · ' . e($_SESSION['role'] ?? '') . '</p>
                </div>
                <form method="post" action="../auth/logout.php" class="logout-form">
                    ' . csrfField() . '
                    <button class="button secondary" type="submit">Logout</button>
                </form>
            </header>';

    showFlash();
}

function pageEnd(): void
{
    echo '</main></body></html>';
}

function getCategories($conn): array
{
    $rows = [];

    $q = mysqli_query(
        $conn,
        "SELECT id_kategori,nama_kategori
         FROM kategori_fasilitas
         ORDER BY nama_kategori"
    );

    if ($q) {
        while ($r = mysqli_fetch_assoc($q)) {
            $rows[] = $r;
        }
    }

    return $rows;
}

function bindDynamic($stmt, $types, &$params): void
{
    if ($types === '') {
        return;
    }

    $args = [$types];

    foreach ($params as $k => &$value) {
        $args[] = &$value;
    }

    call_user_func_array([$stmt, 'bind_param'], $args);
}

function statusClass($status): string
{
    return match ($status) {
        'Selesai' => 'status-selesai',
        'Diproses' => 'status-diproses',
        'Ditolak' => 'status-ditolak',
        default => 'status-menunggu'
    };
}

function validDate($date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', (string) $date);

    return $d && $d->format('Y-m-d') === $date;
}
