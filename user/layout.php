<?php
function customer_page_start($title, $active) {
    $nav = [
        'index.php' => 'Home',
        'bookings.php' => 'Book Session',
        'rentals.php' => 'Rent Equipment',
        'invoices.php' => 'My Invoice',
    ]; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | FiftyFilter</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .customer-hero {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 24px;
            align-items: center;
            margin-bottom: 24px;
        }
        .customer-hero h2 { font-size: clamp(28px, 3.5vw, 42px); line-height: 1.15; }
        .customer-hero .eyebrow { color: var(--accent); font-size: 13px; font-weight: 700; letter-spacing: .08em; }
        .hero-art {
            display: grid;
            place-items: center;
            min-height: 230px;
            border-radius: 18px;
            background: linear-gradient(140deg, #d8f0e9, #eef4f2 55%, #c3e1d8);
        }
        .hero-art svg { width: min(80%, 300px); height: auto; }
        .service-note { color: #536861; }
        .customer-quick-links { display: flex; flex-wrap: wrap; gap: 8px; }
        .invoice-detail dl { display: grid; grid-template-columns: minmax(130px, .4fr) 1fr; gap: 10px 18px; margin: 0; }
        .invoice-detail dt { color: #536861; }
        .invoice-detail dd { margin: 0; font-weight: 600; }
        @media (max-width: 800px) {
            .customer-hero { grid-template-columns: 1fr; }
            .hero-art { min-height: 180px; }
        }
        @media print {
            body { display: block; background: #fff; }
            aside, .hi, main > h1, main > .flash, .invoice-list, .print-hide { display: none !important; }
            main { padding: 0; }
            .invoice-detail { box-shadow: none; border: 0; }
        }
    </style>
</head>
<body>
<aside>
    <a class="brand" href="index.php">FiftyFilter</a>
    <nav>
        <?php foreach ($nav as $file => $label) { ?>
            <a href="<?= h($file) ?>"<?= $active === $file ? ' class="on"' : '' ?>><?= h($label) ?></a>
        <?php } ?>
    </nav>
    <a class="logout" href="../logout.php">Log out</a>
</aside>
<main>
    <p class="hi">Hi, <?= h($_SESSION['customer_name'] ?? 'Customer') ?></p>
    <h1><?= h($title) ?></h1>
    <?php if (!empty($_SESSION['flash'])) { ?>
        <p class="flash"><?= h($_SESSION['flash']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>
<?php
}

function customer_page_end() {
    echo '</main></body></html>';
}
