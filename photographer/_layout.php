<?php
require '../includes/auth.php';

if (empty($_SESSION['photographer_id'])) {
    header('Location: ../login.php');
    exit;
}

function p_badge($status) {
    $s = (string)$status;
    $cls = match (strtolower($s)) {
        'paid', 'completed' => 'good',
        'unpaid', 'cancelled' => 'bad',
        default => ''
    };
    return '<span class="badge ' . $cls . '">' . h($s) . '</span>';
}

function p_page_start($title) {
    $current = basename($_SERVER['PHP_SELF']);
    $name = $_SESSION['photographer_name'] ?? 'Photographer';
    $nav = [
        'index.php'   => 'Home',
        'report.php'  => 'Report',
        'profile.php' => 'My profile',
    ];
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | FiftyFilter</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<aside>
    <a class="brand" href="index.php">FiftyFilter</a>
    <nav>
        <?php foreach ($nav as $file => $label): ?>
            <a href="<?= $file ?>"<?= $current === $file ? ' class="on"' : '' ?>><?= h($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <a class="logout" href="../logout.php">Logout</a>
</aside>
<main>
    <p class="hi">Hi, <?= h($name) ?></p>
    <h1><?= h($title) ?></h1>
    <?php
    if (!empty($_SESSION['flash'])) {
        echo '<p class="flash">' . h($_SESSION['flash']) . '</p>';
        unset($_SESSION['flash']);
    }
}

function p_page_end() {
    echo '</main></body></html>';
}