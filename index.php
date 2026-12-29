<?php
require 'config/db.php';
function h($v) { return htmlspecialchars((string)$v); }
function photo($name, $alt) {
    echo file_exists(__DIR__ . "/images/$name")
        ? '<img class="pic" src="images/' . $name . '" alt="' . h($alt) . '">'
        : '<div class="pic empty">Image here</div>';
}
$items = rows('SELECT * FROM EQUIPMENT ORDER BY EQUIPMENTNAME');
$events = rows('SELECT * FROM EVENT ORDER BY EVENTPRICE');
$types = array_filter(array_unique(array_column($items, 'EQUIPMENTTYPE')));
$pick = $_GET['type'] ?? '';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FiftyFilter | Photography sessions and gear rental</title><link rel="stylesheet" href="css/style.css"></head>
<body class="home">
<header class="top"><a class="brand" href="index.php">FiftyFilter</a>
<div><a href="#gear">Equipment</a><a href="#sessions">Sessions</a><a href="#how">How it works</a><a class="btn" href="login.php">Log in</a></div></header>

<section class="hero"><div><h1>Borrow the gear.<br>Book the shooter.</h1>
<p>Rent cameras, lenses and lights by the day, or book a photographer for your event.</p>
<a class="btn" href="#gear">See equipment</a> <a class="btn ghost" href="#sessions">See sessions</a></div>
<!-- <?php photo('cameraImage.jpg', 'Camera equipment'); ?> -->
</section>

<section id="gear" class="wrap"><h2>Equipment for rent</h2>
<p class="chips"><a href="index.php#gear"<?= $pick === '' ? ' class="on"' : '' ?>>All</a>
<?php foreach ($types as $t) echo '<a href="?type=' . urlencode($t) . '#gear"' . ($pick === $t ? ' class="on"' : '') . '>' . h($t) . '</a>'; ?></p>
<div class="grid">
<?php foreach ($items as $i) { if ($pick !== '' && $i['EQUIPMENTTYPE'] !== $pick) continue; ?>
<article class="card"><?php photo("equipment-{$i['EQUIPMENTID']}.png", $i['EQUIPMENTNAME']); ?>
<h3><?= h($i['EQUIPMENTNAME']) ?></h3><p><b>RM <?= number_format((float)$i['RENTALPRICE'], 2) ?></b> / day</p><p><?= h($i['EQUIPMENTSTATUS']) ?></p></article>
<?php } if (!$items) echo '<p>No equipment yet. Add some from the admin side.</p>'; ?>
</div></section>

<section id="sessions" class="band"><div class="wrap"><h2>Photography sessions</h2><div class="grid">
<?php foreach ($events as $e) echo '<article class="card"><h3>' . h($e['EVENTNAME']) . '</h3><p>' . h($e['EVENTDESC']) . '</p><p><b>RM ' . number_format((float)$e['EVENTPRICE'], 2) . '</b></p></article>';
if (!$events) echo '<p>No sessions yet. Add events from the admin side.</p>'; ?>
</div></div></section>

<section id="how" class="wrap"><h2>How it works</h2><ol class="steps">
<li><h3>Choose</h3>Pick your equipment or a session.</li>
<li><h3>Set the date</h3>Tell us when you need it.</li>
<li><h3>Pay</h3>Settle the invoice by your preferred method.</li>
<li><h3>Shoot</h3>Collect your gear or meet your photographer.</li></ol></section>
<footer>FiftyFilter</footer>
</body></html>
