<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
$types = array_combine($t = ['Camera', 'Lens', 'Lighting', 'Accessory'], $t);
$statuses = array_combine($s = ['Available', 'Out of stock', 'Maintenance'], $s);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)$_POST['id'];
        if (isset($_POST['delete'])) { q('DELETE FROM EQUIPMENT WHERE EQUIPMENTID = :id', ['id' => $id]); done('equipment.php', 'Equipment deleted.'); }
        $b = ['n' => trim($_POST['name']), 't' => $_POST['type'], 's' => $_POST['status'], 'd' => trim($_POST['description']),
              'qty' => (int)$_POST['qty'], 'price' => $_POST['price'], 'parent' => $_POST['parent'], 'a' => $_SESSION['admin_id']];
        if ($id) q('UPDATE EQUIPMENT SET EQUIPMENTNAME=:n, EQUIPMENTTYPE=:t, EQUIPMENTSTATUS=:s, EQUIPMENTDESC=:d, EQUIPMENTQTY=:qty, RENTALPRICE=:price, PARENTEQUIPMENTID=:parent, ADMINID=:a WHERE EQUIPMENTID=:id', $b + ['id' => $id]);
        else q('INSERT INTO EQUIPMENT (EQUIPMENTNAME, EQUIPMENTTYPE, EQUIPMENTSTATUS, EQUIPMENTDESC, EQUIPMENTQTY, RENTALPRICE, PARENTEQUIPMENTID, ADMINID) VALUES (:n,:t,:s,:d,:qty,:price,:parent,:a)', $b);
        done('equipment.php', 'Equipment saved.');
    } catch (RuntimeException $e) { done('equipment.php', friendly($e)); }
}
$f = ['q' => $_GET['q'] ?? '', 'type' => $_GET['type'] ?? '', 'status' => $_GET['status'] ?? ''];
$where = 'WHERE 1=1'; $b = [];
if ($f['q'] !== '') { $where .= " AND LOWER(EQUIPMENTNAME) LIKE '%' || LOWER(:s) || '%'"; $b['s'] = $f['q']; }
if ($f['type']) { $where .= ' AND EQUIPMENTTYPE = :t'; $b['t'] = $f['type']; }
if ($f['status']) { $where .= ' AND EQUIPMENTSTATUS = :st'; $b['st'] = $f['status']; }
page_start('Equipment report'); ?>
<form class="filters"><input name="q" placeholder="Search by name" value="<?= h($f['q']) ?>">
<?php select('type', $types, $f['type'], 'All types'); select('status', $statuses, $f['status'], 'All statuses'); ?>
<button>Search</button><a class="btn" href="?edit=0">Add equipment</a></form>
<div class="split"><section class="panel"><table><tr><th>Name<th>Type<th>Status<th>Qty<th>RM/day<th></tr>
<?php foreach (rows("SELECT * FROM EQUIPMENT $where ORDER BY EQUIPMENTNAME", $b) as $r)
    echo '<tr><td>' . h($r['EQUIPMENTNAME']) . '<td>' . h($r['EQUIPMENTTYPE']) . '<td>' . badge($r['EQUIPMENTSTATUS']) . '<td>' . h($r['EQUIPMENTQTY']) . '<td>' . number_format((float)$r['RENTALPRICE'], 2) . "<td><a href=\"?edit={$r['EQUIPMENTID']}\">Edit</a>"; ?>
</table></section>
</div>
<?php if (isset($_GET['edit'])) { $id = (int)$_GET['edit'];
$e = row('SELECT * FROM EQUIPMENT WHERE EQUIPMENTID = :id', ['id' => $id]) ?? [];
$parents = array_column(rows('SELECT EQUIPMENTID, EQUIPMENTNAME FROM EQUIPMENT WHERE EQUIPMENTID <> :id', ['id' => $id]), 'EQUIPMENTNAME', 'EQUIPMENTID'); ?>
    <style>
    .modal{position:fixed;top:0;left:0;width:100%;height:100%;z-index:9999;display:flex;padding:20px;overflow-y:auto;background:rgba(0,0,0,.65)}
    .modal form{width:100%;max-width:440px;margin:auto;height:max-content}
    </style>
    <div class="modal">
        <form method="post" class="panel"><h2><?= $id ? 'Edit' : 'Add' ?> equipment</h2><?= token() ?><input type="hidden" name="id" value="<?= $id ?>">
        <?php field('Name', 'name', $e['EQUIPMENTNAME'] ?? '');
        echo '<label>Type'; select('type', $types, $e['EQUIPMENTTYPE'] ?? ''); echo '</label><label>Status'; select('status', $statuses, $e['EQUIPMENTSTATUS'] ?? ''); echo '</label>';
        field('Description', 'description', $e['EQUIPMENTDESC'] ?? '', 'text', 'maxlength="500"');
        field('Quantity', 'qty', $e['EQUIPMENTQTY'] ?? '', 'number', 'min="0" required');
        field('Rental price per day (RM)', 'price', $e['RENTALPRICE'] ?? '', 'number', 'min="0" step="0.01" required');
        echo '<label>Part of'; select('parent', $parents, $e['PARENTEQUIPMENTID'] ?? '', 'None'); echo '</label>'; ?>
        <button>Save changes</button><?php if ($id) echo '<button name="delete" class="danger" formnovalidate>Delete</button>'; ?>
        <a class="btn ghost" href="equipment.php">Cancel</a></form>
    </div>
<?php } ?>

<?php page_end();
