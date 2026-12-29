<?php
require 'includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== $_POST['confirm']) $error = 'The passwords do not match.';
    else try {
        $id = insert_id('INSERT INTO USERS (USERIC, USERNAME, USEREMAIL, USERPHONE, USERPASS) VALUES (:ic,:n,:e,:ph,:pw)', 'USERID',
            ['ic' => trim($_POST['ic']), 'n' => trim($_POST['name']), 'e' => trim($_POST['email']), 'ph' => trim($_POST['phone']),
             'pw' => password_hash($_POST['password'], PASSWORD_DEFAULT)]);
        q('INSERT INTO CUSTOMER (USERID, ADDRESS) VALUES (:id, :a)', ['id' => $id, 'a' => trim($_POST['address'])]);
        done('login.php', 'Account created. You can log in now.');
    } catch (RuntimeException $e) { $error = friendly($e); }
}
$title = 'Sign up'; require 'includes/auth_top.php'; ?>
<h1>Create your account</h1><p>Sign up to book sessions and rent equipment.</p>
<?php if ($error) echo '<p class="flash">' . h($error) . '</p>'; ?>
<form method="post"><?= token() ?>
<?php field('Full name', 'name', $_POST['name'] ?? ''); field('IC number', 'ic', $_POST['ic'] ?? '');
field('Email', 'email', $_POST['email'] ?? '', 'email'); field('Phone number', 'phone', $_POST['phone'] ?? '');
field('Password', 'password', '', 'password', 'minlength="8" required'); field('Confirm password', 'confirm', '', 'password');
field('Address', 'address', $_POST['address'] ?? '', 'text', 'maxlength="255"'); ?>
<button>Create account</button></form>
<p class="switch">Already have an account? <a href="login.php">Log in</a></p>
</section></body></html>