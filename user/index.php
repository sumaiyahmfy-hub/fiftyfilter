<?php
require '../includes/auth.php';
if (empty($_SESSION['customer_id'])) { header('Location: ../login.php'); exit; }
$equipment = rows('SELECT * FROM EQUIPMENT ORDER BY EQUIPMENTNAME');
$events = rows('SELECT * FROM EVENT ORDER BY EVENTPRICE');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Customer home | FiftyFilter</title><link rel="stylesheet" href="../css/style.css"></head>
<body class="home">
<header class="top"><a class="brand" href="index.php">FiftyFilter</a>
<div><a href="index.php">Home</a><a href="../index.php#sessions">Book Session</a><a href="../index.php#gear">Rent Equipment</a><a href="invoices.php">My Invoice</a><a class="btn" href="../logout.php">Log out</a></div></header>

<section class="hero"><div><p class="hi">Welcome, <?= h($_SESSION['customer_name']) ?></p>
<h1>Make room for<br>the moments.</h1>
<p>Discover photography sessions and equipment rentals for your next shoot, event or creative project.</p>
<a class="btn" href="../index.php#sessions">Book a session</a>
<a class="btn ghost" href="../index.php#gear">Explore equipment</a></div>
<?php if (is_file(__DIR__ . '/../images/hero.png')) { ?>
<img class="pic" src="../images/hero.png" alt="Photography equipment">
<?php } else { ?>
<div class="pic empty" role="img" aria-label="Photography equipment">Photography sessions and equipment rentals</div>
<?php } ?></section>

<section class="wrap"><h2>Get started</h2>
<div class="grid">
<article class="card"><h3>Book a photography session</h3><p>Explore session options and find the right photographer service for your occasion.</p>
<a class="btn" href="../index.php#sessions">Browse sessions</a></article>
<article class="card"><h3>Rent equipment</h3><p>Browse cameras, lenses, lighting and accessories available for rent.</p>
<a class="btn" href="../index.php#gear">Browse equipment</a></article>
<article class="card"><h3>Keep track of invoices</h3><p>Review your bookings, rental charges and invoice payment status.</p>
<a class="btn" href="invoices.php">View my invoices</a></article>
</div></section>

<section class="band"><div class="wrap"><h2>Photography services</h2>
<p>Choose a photography session for your event or rent the equipment you need for your own shoot.</p>
<div class="grid">
<?php foreach ($events as $event) { ?>
<article class="card"><h3><?= h($event['EVENTNAME']) ?></h3>
<p><?= h($event['EVENTDESC']) ?></p><p><b>RM <?= number_format((float)$event['EVENTPRICE'], 2) ?></b></p></article>
<?php } if (!$events) { ?><p>No photography sessions are listed yet.</p><?php } ?>
</div>
<p><a class="btn" href="../index.php#sessions">See all sessions</a></p></div></section>

<section class="wrap"><h2>Equipment for rent</h2><div class="grid">
<?php foreach ($equipment as $item) { ?>
<article class="card"><h3><?= h($item['EQUIPMENTNAME']) ?></h3>
<p><?= h($item['EQUIPMENTTYPE']) ?> · <?= h($item['EQUIPMENTSTATUS']) ?></p>
<p><b>RM <?= number_format((float)$item['RENTALPRICE'], 2) ?></b> / day</p></article>
<?php } if (!$equipment) { ?><p>No equipment is listed yet.</p><?php } ?>
</div><p><a class="btn" href="../index.php#gear">See all equipment</a></p></section>

<footer>FiftyFilter</footer>
</body></html>
