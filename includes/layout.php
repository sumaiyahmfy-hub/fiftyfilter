<?php
function page_start($title) {
    $nav = [
        'dashboard' => 'Dashboard',
        'equipment' => 'Equipment',
        'photographers' => 'Photographers',
        'events' => 'Events',
        'invoices' => 'Invoices'
    ];
    $here = basename($_SERVER['PHP_SELF'], '.php'); ?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> | FiftyFilter</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>


<aside id="sidebar">

    <div class="sidebar-header">
        <!-- <strong class="brand">FiftyFilter</strong> -->

        <button type="button" class="sidebar-toggle" onclick="toggleSidebar()">
            ☰
        </button>
    </div>

    <nav>
        <?php foreach ($nav as $f => $n)
            echo "<a href=\"$f.php\"" .
            ($f === $here ? ' class="on"' : '') .
            ">$n</a>";
        ?>
    </nav>

    <a class="logout" href="../logout.php" title="Log out" aria-label="Log out">
        <span class="logout-text">Log out</span>
        <svg class="logout-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
        </svg>
    </a>

</aside>

<main>
    <header class="admin-header">
        <strong class="brand">FiftyFilter</strong>
        <p class="hi">Hi, Admin <?= h($_SESSION['admin_name']) ?></p>
    </header>

    <div class="page-content">
        <h1><?= h($title) ?></h1>

<?php
if (!empty($_SESSION['flash'])) {
    echo '<p class="flash">' . h($_SESSION['flash']) . '</p>';
    unset($_SESSION['flash']);
}
}

function page_end() {
?>
    </div> <!-- Close page-content -->
    <footer class="admin-footer">&copy; <?= date('Y') ?> FiftyFilter. All rights reserved.</footer>
</main>

<script>
function toggleSidebar() {
    document.body.classList.toggle('sidebar-closed');
}
</script>

</body>
</html>
<?php
}


