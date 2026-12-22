<?php
require '../includes/auth.php';
if (empty($_SESSION['customer_id'])) { header('Location: ../login.php'); exit; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>FiftyFilter</title><link rel="stylesheet" href="../css/style.css"></head>
<body><main><h1>Hi, <?= h($_SESSION['customer_name']) ?></h1><p>Your customer pages are coming soon.</p><a class="btn" href="../logout.php">Log out</a></main></body></html>
