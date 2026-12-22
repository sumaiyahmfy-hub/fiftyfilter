<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
page_start('Admin dashboard'); ?>
<div class="stats">
<?php foreach ([
    'Bookings' => 'SELECT COUNT(*) FROM BOOKING',
    'Active rentals' => "SELECT COUNT(*) FROM EQUIPMENT_RENTAL WHERE RENTALSTATUS = 'Active'",
    'Unpaid invoices' => "SELECT COUNT(*) FROM INVOICE WHERE INVOICESTATUS = 'Unpaid'"] as $label => $sql)
    echo "<div class=\"panel\">$label<b>" . val($sql) . '</b></div>'; ?>
</div>
<div class="split"><section class="panel"><h2>Equipment</h2><table><tr><th>Name<th>Type<th>Status<th>Qty<th>RM/day<th></tr>
<?php foreach (rows('SELECT * FROM EQUIPMENT ORDER BY EQUIPMENTNAME') as $r)
    echo '<tr><td>' . h($r['EQUIPMENTNAME']) . '<td>' . h($r['EQUIPMENTTYPE']) . '<td>' . badge($r['EQUIPMENTSTATUS']) . '<td>' . h($r['EQUIPMENTQTY']) . '<td>' . number_format((float)$r['RENTALPRICE'], 2) . "<td><a href=\"equipment.php?edit={$r['EQUIPMENTID']}\">Edit</a>"; ?>
</table><a class="btn" href="equipment.php?edit=0">Add equipment</a></section>
<section class="panel"><h2>Photographers I supervise</h2>
<?php foreach (rows('SELECT u.USERNAME, p.SPECIALITY FROM PHOTOGRAPHER p JOIN USERS u ON u.USERID = p.USERID WHERE p.ADMINID = :a', ['a' => $_SESSION['admin_id']]) as $r)
    echo '<p>' . h($r['USERNAME']) . ' <small>' . h($r['SPECIALITY']) . '</small></p>'; ?>
<a class="btn" href="photographers.php">Manage photographers</a></section></div>
<?php page_end();
