<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
$methods = array_combine($m = ['Online banking', 'E-wallet', 'Card', 'Cash'], $m);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)$_POST['id'];
        $s = q("UPDATE INVOICE SET INVOICESTATUS='Paid' WHERE INVOICEID=:id AND INVOICESTATUS <> 'Paid'", ['id' => $id], false);
        if (oci_num_rows($s)) q("INSERT INTO PAYMENT (PAYMENTAMOUNT, PAYMENTMETHOD, PAYMENTSTATUS, INVOICEID)
            SELECT TOTALAMOUNT, :m, 'Success', INVOICEID FROM INVOICE WHERE INVOICEID=:id", ['m' => $_POST['method'], 'id' => $id], false);
        oci_commit(db());
        done("invoices.php?view=$id", 'Invoice marked as paid.');
    } catch (RuntimeException $e) { done('invoices.php', friendly($e)); }
}
$base = "SELECT * FROM (SELECT i.INVOICEID, i.TOTALAMOUNT, i.INVOICESTATUS, TO_CHAR(i.INVOICEDATE,'DD Mon YYYY') IDATE, u.USERNAME,
    CASE WHEN i.BOOKINGID IS NOT NULL THEN 'Booking' ELSE 'Rental' END KIND, e.EVENTNAME
    FROM INVOICE i LEFT JOIN BOOKING b ON b.BOOKINGID=i.BOOKINGID LEFT JOIN EVENT e ON e.EVENTID=b.EVENTID
    LEFT JOIN EQUIPMENT_RENTAL r ON r.EQUIPMENTRENTALID=i.EQUIPMENTRENTALID
    LEFT JOIN USERS u ON u.USERID=COALESCE(b.CUSTID, r.CUSTID))";
$f = ['q' => $_GET['q'] ?? '', 'type' => $_GET['type'] ?? '', 'status' => $_GET['status'] ?? ''];
$where = 'WHERE 1=1'; $b = [];
if ($f['q'] !== '') { $where .= " AND LOWER(USERNAME) LIKE '%' || LOWER(:s) || '%'"; $b['s'] = $f['q']; }
if ($f['type']) { $where .= ' AND KIND = :k'; $b['k'] = $f['type']; }
if ($f['status']) { $where .= ' AND INVOICESTATUS = :st'; $b['st'] = $f['status']; }
page_start('Invoices report'); ?>
<form class="filters"><input name="q" placeholder="Search by customer" value="<?= h($f['q']) ?>">
<?php select('type', ['Booking' => 'Booking', 'Rental' => 'Rental'], $f['type'], 'All types');
select('status', ['Paid' => 'Paid', 'Unpaid' => 'Unpaid'], $f['status'], 'All statuses'); ?><button>Search</button></form>
<div class="split"><section class="panel"><table><tr><th>Invoice<th>Customer<th>For<th>Date<th>Total<th>Status</tr>
<?php foreach (rows("$base $where ORDER BY INVOICEID DESC", $b) as $r)
    echo "<tr><td><a href=\"?view={$r['INVOICEID']}\">INV-{$r['INVOICEID']}</a><td>" . h($r['USERNAME']) . '<td>' . h(trim("{$r['KIND']} {$r['EVENTNAME']}")) . '<td>' . $r['IDATE'] . '<td>RM ' . number_format((float)$r['TOTALAMOUNT'], 2) . '<td>' . badge($r['INVOICESTATUS']); ?>
</table></section>
<?php if ($v = row("$base WHERE INVOICEID = :id", ['id' => (int)($_GET['view'] ?? 0)])) { ?>
<section class="panel"><h2>INV-<?= $v['INVOICEID'] ?></h2>
<p>Customer: <?= h($v['USERNAME']) ?></p><p>For: <?= h(trim("{$v['KIND']} {$v['EVENTNAME']}")) ?></p><p>Date: <?= $v['IDATE'] ?></p>
<p>Total: RM <?= number_format((float)$v['TOTALAMOUNT'], 2) ?></p><p><?= badge($v['INVOICESTATUS']) ?></p>
<?php foreach (rows('SELECT PAYMENTMETHOD, PAYMENTSTATUS FROM PAYMENT WHERE INVOICEID=:id', ['id' => $v['INVOICEID']]) as $p)
    echo '<p>' . h($p['PAYMENTMETHOD']) . ' ' . badge($p['PAYMENTSTATUS']) . '</p>';
if ($v['INVOICESTATUS'] !== 'Paid') { ?>
<form method="post"><?= token() ?><input type="hidden" name="id" value="<?= $v['INVOICEID'] ?>"><?php select('method', $methods, ''); ?><button>Mark as paid</button></form>
<?php } ?><button onclick="window.print()">Print or save as PDF</button></section>
<?php } ?></div>
<?php page_end();
