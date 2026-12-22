<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)$_POST['id'];
        if (isset($_POST['delete'])) { q('DELETE FROM EVENT WHERE EVENTID = :id', ['id' => $id]); done('events.php', 'Event deleted.'); }
        $b = ['n' => trim($_POST['name']), 'p' => $_POST['price'], 'd' => trim($_POST['description'])];
        if ($id) q('UPDATE EVENT SET EVENTNAME=:n, EVENTPRICE=:p, EVENTDESC=:d WHERE EVENTID=:id', $b + ['id' => $id]);
        else q('INSERT INTO EVENT (EVENTNAME, EVENTPRICE, EVENTDESC) VALUES (:n,:p,:d)', $b);
        done('events.php', 'Event saved.');
    } catch (RuntimeException $e) { done('events.php', friendly($e)); }
}
$s = $_GET['q'] ?? '';
page_start('Events'); ?>
<form class="filters"><input name="q" placeholder="Search by name" value="<?= h($s) ?>"><button>Search</button><a class="btn" href="?edit=0">Add event</a></form>
<div class="split"><section class="panel"><table><tr><th>Name<th>Description<th>Price (RM)<th></tr>
<?php foreach (rows("SELECT * FROM EVENT WHERE LOWER(EVENTNAME) LIKE '%' || LOWER(:s) || '%' OR :s IS NULL ORDER BY EVENTNAME", ['s' => $s]) as $r)
    echo '<tr><td>' . h($r['EVENTNAME']) . '<td>' . h($r['EVENTDESC']) . '<td>' . number_format((float)$r['EVENTPRICE'], 2) . "<td><a href=\"?edit={$r['EVENTID']}\">Edit</a>"; ?>
</table></section>
<?php if (isset($_GET['edit'])) { $id = (int)$_GET['edit']; $e = row('SELECT * FROM EVENT WHERE EVENTID = :id', ['id' => $id]) ?? []; ?>
<form method="post" class="panel"><h2><?= $id ? 'Edit' : 'Add' ?> event</h2><?= token() ?><input type="hidden" name="id" value="<?= $id ?>">
<?php field('Name', 'name', $e['EVENTNAME'] ?? ''); field('Price (RM)', 'price', $e['EVENTPRICE'] ?? '', 'number', 'min="0" step="0.01" required');
field('Description', 'description', $e['EVENTDESC'] ?? '', 'text', 'maxlength="500"'); ?>
<button>Save changes</button><?php if ($id) echo '<button name="delete" class="danger" formnovalidate>Delete</button>'; ?></form>
<?php } ?></div>
<?php page_end();
