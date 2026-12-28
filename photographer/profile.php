<?php
require '_layout.php';

$pid = $_SESSION['photographer_id'];
$error = '';

$me = row(
    'SELECT u.USERID, u.USERIC, u.USERNAME, u.USEREMAIL, u.USERPHONE, u.USERPASS,
            p.SPECIALITY, p.YEARSOFEXPERIENCE,
            a.USERNAME AS ADMINNAME
     FROM USERS u
     JOIN PHOTOGRAPHER p ON p.USERID = u.USERID
     LEFT JOIN USERS a ON a.USERID = p.ADMINID
     WHERE u.USERID = :pid',
    ['pid' => $pid]
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'profile') {
        $name  = trim($_POST['username'] ?? '');
        $phone = trim($_POST['userphone'] ?? '');
        $spec  = trim($_POST['speciality'] ?? '');
        $years = $_POST['years'] === '' ? null : (int)$_POST['years'];

        if ($name === '') {
            $error = 'Name is required.';
        } else {
            q('UPDATE USERS SET USERNAME = :n, USERPHONE = :ph WHERE USERID = :pid', [
                'n' => $name, 'ph' => $phone, 'pid' => $pid
            ]);
            q('UPDATE PHOTOGRAPHER SET SPECIALITY = :sp, YEARSOFEXPERIENCE = :yr WHERE USERID = :pid', [
                'sp' => $spec, 'yr' => $years, 'pid' => $pid
            ]);
            $_SESSION['photographer_name'] = $name;
            $_SESSION['flash'] = 'Profile updated.';
            header('Location: profile.php');
            exit;
        }
    }

    if ($action === 'password') {
        $cur = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $cfm = $_POST['confirm_password'] ?? '';

        if (!password_verify($cur, $me['USERPASS'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $error = 'New password must be at least 6 characters.';
        } elseif ($new !== $cfm) {
            $error = 'New passwords do not match.';
        } else {
            q('UPDATE USERS SET USERPASS = :pw WHERE USERID = :pid', [
                'pw' => password_hash($new, PASSWORD_DEFAULT),
                'pid' => $pid
            ]);
            $_SESSION['flash'] = 'Password updated.';
            header('Location: profile.php');
            exit;
        }
    }
}

p_page_start('Photographer Profile');
if ($error) echo '<p class="flash">' . h($error) . '</p>';
?>

<div class="split">
    <section class="panel">
        <h2>My Details</h2>
        <form method="post">
            <?= function_exists('token') ? token() : '' ?>
            <input type="hidden" name="action" value="profile">
            <label>Full Name
                <input type="text" name="username" value="<?= h($me['USERNAME']) ?>" required>
            </label>
            <label>Phone Number
                <input type="text" name="userphone" value="<?= h($me['USERPHONE']) ?>">
            </label>
            <label>Speciality
                <input type="text" name="speciality" value="<?= h($me['SPECIALITY']) ?>" placeholder="e.g. Wedding & Portraits">
            </label>
            <label>Years of Experience
                <input type="number" name="years" min="0" max="60" value="<?= h($me['YEARSOFEXPERIENCE']) ?>">
            </label>
            <button type="submit">Save profile</button>
        </form>
    </section>

    <div style="display:flex;flex-direction:column;gap:18px">
        <section class="panel">
            <h2>Account Info</h2>
            <p><strong>Email:</strong><br><?= h($me['USEREMAIL']) ?></p>
            <p><strong>IC Number:</strong><br><?= h($me['USERIC'] ?: '-') ?></p>
            <p><strong>Supervised by:</strong><br><?= h($me['ADMINNAME'] ?: 'Admin') ?></p>
        </section>

        <section class="panel">
            <h2>Change Password</h2>
            <form method="post">
                <?= function_exists('token') ? token() : '' ?>
                <input type="hidden" name="action" value="password">
                <label>Current Password
                    <input type="password" name="current_password" required>
                </label>
                <label>New Password
                    <input type="password" name="new_password" required>
                </label>
                <label>Confirm New Password
                    <input type="password" name="confirm_password" required>
                </label>
                <button type="submit">Update password</button>
            </form>
        </section>
    </div>
</div>

<?php p_page_end(); ?>