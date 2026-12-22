<?php
require 'includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = row('SELECT u.USERID, u.USERNAME, u.USERPASS FROM USERS u JOIN ADMIN a ON a.USERID = u.USERID
              WHERE LOWER(u.USEREMAIL) = LOWER(:email)', ['email' => trim($_POST['email'])]);
    if ($u && password_verify($_POST['password'], $u['USERPASS'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $u['USERID'];
        $_SESSION['admin_name'] = $u['USERNAME'];
        header('Location: admin/dashboard.php'); exit;
    }
    $error = 'Wrong email or password.';
} ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in | FiftyFilter</title><link rel="stylesheet" href="css/style.css"></head><body class="login">
<section class="cover"><strong class="brand">FiftyFilter</strong><div class="lens"></div>
<h2>Welcome back</h2><p>Bookings, rentals and invoices in one place.</p></section>
<form method="post" class="panel"><h1>Log in</h1>
<?php if ($error) echo '<p class="flash">' . h($error) . '</p>';
echo token(); field('Email', 'email', $_POST['email'] ?? '', 'email'); field('Password', 'password', '', 'password'); ?>
<button>Log in</button></form></body></html>
