<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)$_POST['id'];
        if (isset($_POST['delete'])) {
            q('DELETE FROM PHOTOGRAPHER WHERE USERID = :id', ['id' => $id], false);
            q('DELETE FROM USERS WHERE USERID = :id', ['id' => $id]);
            done('photographers.php', 'Photographer deleted.');
        }
        $u = ['ic' => trim($_POST['ic']), 'n' => trim($_POST['name']), 'e' => trim($_POST['email']), 'ph' => trim($_POST['phone'])];
        $p = ['sp' => trim($_POST['speciality']), 'y' => (int)$_POST['years'], 'a' => $_SESSION['admin_id']];
        if ($id) {
            q('UPDATE USERS SET USERIC=:ic, USERNAME=:n, USEREMAIL=:e, USERPHONE=:ph WHERE USERID=:id', $u + ['id' => $id], false);
            q('UPDATE PHOTOGRAPHER SET SPECIALITY=:sp, YEARSOFEXPERIENCE=:y, ADMINID=:a WHERE USERID=:id', $p + ['id' => $id]);
        } else {
            $new = insert_id('INSERT INTO USERS (USERIC, USERNAME, USEREMAIL, USERPHONE, USERPASS) VALUES (:ic,:n,:e,:ph,:pw)', 'USERID',
                $u + ['pw' => password_hash($_POST['password'], PASSWORD_DEFAULT)]);
            q('INSERT INTO PHOTOGRAPHER (USERID, SPECIALITY, YEARSOFEXPERIENCE, ADMINID) VALUES (:id,:sp,:y,:a)', $p + ['id' => $new]);
        }
        done('photographers.php', 'Photographer saved.');
    } catch (RuntimeException $e) { done('photographers.php', friendly($e)); }
}
$s = $_GET['q'] ?? '';
$base = 'SELECT u.*, p.SPECIALITY, p.YEARSOFEXPERIENCE FROM PHOTOGRAPHER p JOIN USERS u ON u.USERID = p.USERID';
page_start('Photographers'); ?>
<form class="filters"><input name="q" placeholder="Search by name" value="<?= h($s) ?>"><button>Search</button><a class="btn" href="?edit=0">Add photographer</a></form>
<div class="split"><section class="panel"><table><tr><th>Name<th>Speciality<th>Years<th>Phone<th></tr>
<?php foreach (rows("$base WHERE LOWER(u.USERNAME) LIKE '%' || LOWER(:s) || '%' OR :s IS NULL ORDER BY u.USERNAME", ['s' => $s]) as $r)
    echo '<tr><td>' . h($r['USERNAME']) . '<td>' . h($r['SPECIALITY']) . '<td>' . h($r['YEARSOFEXPERIENCE']) . '<td>' . h($r['USERPHONE']) . "<td><a href=\"?edit={$r['USERID']}\">Edit</a>"; ?>
</table></section>

</div>
<?php if (isset($_GET['edit'])) { $id = (int)$_GET['edit']; $e = row("$base WHERE u.USERID = :id", ['id' => $id]) ?? []; ?>
<style>
.modal{position:fixed;top:0;left:0;width:100%;height:100%;z-index:9999;display:flex;padding:20px;overflow-y:auto;background:rgba(0,0,0,.65)}
.modal form{width:100%;max-width:440px;margin:auto;height:max-content}
</style>
<div class="modal">
<form method="post" class="panel"><h2><?= $id ? 'Edit' : 'Add' ?> photographer</h2><?= token() ?><input type="hidden" name="id" value="<?= $id ?>">
<?php field('Name', 'name', $e['USERNAME'] ?? ''); field('IC / passport', 'ic', $e['USERIC'] ?? '');
field('Email', 'email', $e['USEREMAIL'] ?? '', 'email'); field('Phone', 'phone', $e['USERPHONE'] ?? '');
if (!$id) field('Password', 'password', '', 'password', 'minlength="8" required');
field('Speciality', 'speciality', $e['SPECIALITY'] ?? ''); field('Years of experience', 'years', $e['YEARSOFEXPERIENCE'] ?? '', 'number', 'min="0" required'); ?>
<button>Save changes</button><?php if ($id) echo '<button name="delete" class="danger" formnovalidate>Delete</button>'; ?>
<a class="btn ghost" href="photographers.php">Cancel</a></form>
</div>
<?php } ?>
<?php page_end();
