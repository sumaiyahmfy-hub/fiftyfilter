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

<div class="split">
<section class="panel"><h2>Recently added equipment</h2>
<table><tr><th>Name<th>Type<th>Status<th>Qty<th>RM/day</tr>
<?php foreach (rows('SELECT * FROM EQUIPMENT ORDER BY EQUIPMENTID DESC FETCH FIRST 5 ROWS ONLY') as $r)
    echo '<tr><td>' . h($r['EQUIPMENTNAME']) . '<td>' . h($r['EQUIPMENTTYPE']) . '<td>' . badge($r['EQUIPMENTSTATUS']) . '<td>' . h($r['EQUIPMENTQTY']) . '<td>' . number_format((float)$r['RENTALPRICE'], 2); ?>
</table></section>

<section class="panel"><h2>Recently added events</h2>
<table><tr><th>Event<th>Price (RM)</tr>
<?php foreach (rows('SELECT * FROM EVENT ORDER BY EVENTID DESC FETCH FIRST 5 ROWS ONLY') as $r)
    echo '<tr><td>' . h($r['EVENTNAME']) . '<td>' . number_format((float)$r['EVENTPRICE'], 2); ?>
</table></section>
</div>
<?php page_end();