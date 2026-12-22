<?php
require 'includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = row('SELECT USERID, USERNAME, USERPASS FROM USERS WHERE LOWER(USEREMAIL) = LOWER(:email)', ['email' => trim($_POST['email'])]);
    if ($u && password_verify($_POST['password'], $u['USERPASS'])) {
        // role => [table, page after login]
        foreach (['admin' => ['ADMIN', 'admin/dashboard.php'], 'photographer' => ['PHOTOGRAPHER', 'photographer/index.php'],
                  'customer' => ['CUSTOMER', 'user/index.php']] as $role => [$table, $page]) {
            if (!val("SELECT COUNT(*) FROM $table WHERE USERID = :id", ['id' => $u['USERID']])) continue;
            session_regenerate_id(true);
            unset($_SESSION['admin_id'], $_SESSION['photographer_id'], $_SESSION['customer_id']);
            $_SESSION["{$role}_id"] = $u['USERID'];
            $_SESSION["{$role}_name"] = $u['USERNAME'];
            header("Location: $page"); exit;
        }
        $error = 'This account has no role yet. Contact the admin.';
    } else $error = 'Wrong email or password.';
}
$title = 'Log in'; require 'includes/auth_top.php'; ?>
<h1>Welcome back!</h1><p>Log in to manage your bookings, rentals and shoots.</p>
<?php if (!empty($_SESSION['flash'])) { echo '<p class="flash">' . h($_SESSION['flash']) . '</p>'; unset($_SESSION['flash']); }
if ($error) echo '<p class="flash">' . h($error) . '</p>'; ?>
<form method="post"><?= token() ?>
<?php field('Email', 'email', $_POST['email'] ?? '', 'email'); field('Password', 'password', '', 'password'); ?>
<label class="show"><input type="checkbox" onclick="this.form.password.type = this.checked ? 'text' : 'password'"> Show password</label>
<button>Log in</button></form>
<p class="switch">Don't have an account? <a href="signup.php">Sign up here</a></p>
</section></body></html>
