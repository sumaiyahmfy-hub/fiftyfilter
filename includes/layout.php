<?php
function page_start($title) {
    $nav = ['dashboard' => 'Dashboard', 'equipment' => 'Equipment', 'photographers' => 'Photographers', 'events' => 'Events', 'invoices' => 'Invoices'];
    $here = basename($_SERVER['PHP_SELF'], '.php'); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> | FiftyFilter</title><link rel="stylesheet" href="../css/style.css"></head><body>
<aside><strong class="brand">FiftyFilter</strong>
<nav><?php foreach ($nav as $f => $n) echo "<a href=\"$f.php\"" . ($f === $here ? ' class="on"' : '') . ">$n</a>"; ?></nav>
<a class="logout" href="../logout.php">Log out</a></aside>
<main><p class="hi">Hi, Admin <?= h($_SESSION['admin_name']) ?></p><h1><?= h($title) ?></h1>
<?php if (!empty($_SESSION['flash'])) { echo '<p class="flash">' . h($_SESSION['flash']) . '</p>'; unset($_SESSION['flash']); }
}
function page_end() { echo '</main></body></html>'; }
