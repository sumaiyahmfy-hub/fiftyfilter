<?php
require '_layout.php';

$pid = $_SESSION['photographer_id'];
$search = trim($_GET['q'] ?? '');
$when = $_GET['when'] ?? '';

$stats = [
    'Total bookings'   => val('SELECT COUNT(*) FROM BOOKING WHERE PHOTOGRAPHERID = :pid', ['pid' => $pid]),
    'Upcoming shoots'  => val('SELECT COUNT(*) FROM BOOKING WHERE PHOTOGRAPHERID = :pid AND BOOKINGDATE >= TRUNC(SYSDATE)', ['pid' => $pid]),
    'Completed shoots' => val('SELECT COUNT(*) FROM BOOKING WHERE PHOTOGRAPHERID = :pid AND BOOKINGDATE < TRUNC(SYSDATE)', ['pid' => $pid]),
];

$sql = "SELECT b.BOOKINGID,
               TO_CHAR(b.BOOKINGDATE, 'DD/MM/YYYY') AS BOOKINGDATE_FMT,
               e.EVENTNAME,
               e.EVENTPRICE,
               cu.USERNAME AS CUSTOMERNAME,
               cu.USERPHONE AS CUSTOMERPHONE,
               NVL(i.INVOICESTATUS, 'Pending') AS INVOICESTATUS
        FROM BOOKING b
        JOIN EVENT e ON e.EVENTID = b.EVENTID
        JOIN USERS cu ON cu.USERID = b.CUSTID
        LEFT JOIN INVOICE i ON i.BOOKINGID = b.BOOKINGID
        WHERE b.PHOTOGRAPHERID = :pid";

$binds = ['pid' => $pid];

if ($search !== '') {
    $sql .= ' AND (LOWER(cu.USERNAME) LIKE LOWER(:q) OR LOWER(e.EVENTNAME) LIKE LOWER(:q))';
    $binds['q'] = "%$search%";
}
if ($when === 'upcoming') {
    $sql .= ' AND b.BOOKINGDATE >= TRUNC(SYSDATE)';
} elseif ($when === 'past') {
    $sql .= ' AND b.BOOKINGDATE < TRUNC(SYSDATE)';
}

$sql .= ' ORDER BY b.BOOKINGDATE DESC, b.BOOKINGID DESC';
$bookings = rows($sql, $binds);

p_page_start('Photographer Report');
?>

<div class="stats">
    <?php foreach ($stats as $label => $count): ?>
        <div class="panel"><?= h($label) ?><b><?= (int)$count ?></b></div>
    <?php endforeach; ?>
</div>

<section class="panel">
    <form class="filters" method="get">
        <input type="text" name="q" value="<?= h($search) ?>" placeholder="Search customer or event...">
        <select name="when">
            <option value="">All dates</option>
            <option value="upcoming"<?= $when === 'upcoming' ? ' selected' : '' ?>>Upcoming</option>
            <option value="past"<?= $when === 'past' ? ' selected' : '' ?>>Completed</option>
        </select>
        <button type="submit">Filter</button>
        <?php if ($search !== '' || $when !== ''): ?>
            <a class="btn ghost" href="report.php">Reset</a>
        <?php endif; ?>
        <button type="button" class="ghost" onclick="window.print()">Print</button>
    </form>

    <?php if (!$bookings): ?>
        <p>No bookings assigned to you yet.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Event</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Price (RM)</th>
                <th>Invoice</th>
            </tr>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td>#<?= h($b['BOOKINGID']) ?></td>
                    <td><?= h($b['BOOKINGDATE_FMT']) ?></td>
                    <td><?= h($b['EVENTNAME']) ?></td>
                    <td><?= h($b['CUSTOMERNAME']) ?></td>
                    <td><?= h($b['CUSTOMERPHONE'] ?: '-') ?></td>
                    <td><?= number_format((float)$b['EVENTPRICE'], 2) ?></td>
                    <td><?= p_badge($b['INVOICESTATUS']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>

<?php p_page_end(); ?>