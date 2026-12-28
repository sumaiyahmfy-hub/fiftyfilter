<?php
require '_layout.php';

$pid = $_SESSION['photographer_id'];

$stats = [
    'Upcoming shoots'  => val('SELECT COUNT(*) FROM BOOKING WHERE PHOTOGRAPHERID = :pid AND BOOKINGDATE >= TRUNC(SYSDATE)', ['pid' => $pid]),
    'Completed shoots' => val('SELECT COUNT(*) FROM BOOKING WHERE PHOTOGRAPHERID = :pid AND BOOKINGDATE < TRUNC(SYSDATE)', ['pid' => $pid]),
    'Total bookings'   => val('SELECT COUNT(*) FROM BOOKING WHERE PHOTOGRAPHERID = :pid', ['pid' => $pid]),
];

$upcoming = rows(
    "SELECT b.BOOKINGID,
            TO_CHAR(b.BOOKINGDATE, 'DD/MM/YYYY') AS BOOKINGDATE_FMT,
            e.EVENTNAME,
            cu.USERNAME AS CUSTOMERNAME,
            cu.USERPHONE AS CUSTOMERPHONE,
            NVL(i.INVOICESTATUS, 'Pending') AS INVOICESTATUS
     FROM BOOKING b
     JOIN EVENT e ON e.EVENTID = b.EVENTID
     JOIN USERS cu ON cu.USERID = b.CUSTID
     LEFT JOIN INVOICE i ON i.BOOKINGID = b.BOOKINGID
     WHERE b.PHOTOGRAPHERID = :pid
       AND b.BOOKINGDATE >= TRUNC(SYSDATE)
     ORDER BY b.BOOKINGDATE ASC, b.BOOKINGID ASC
     FETCH FIRST 5 ROWS ONLY",
    ['pid' => $pid]
);

$me = row(
    'SELECT p.SPECIALITY, p.YEARSOFEXPERIENCE, a.USERNAME AS ADMINNAME
     FROM PHOTOGRAPHER p
     LEFT JOIN USERS a ON a.USERID = p.ADMINID
     WHERE p.USERID = :pid',
    ['pid' => $pid]
);

p_page_start('Photographer Home');
?>

<div class="stats">
    <?php foreach ($stats as $label => $count): ?>
        <div class="panel"><?= h($label) ?><b><?= (int)$count ?></b></div>
    <?php endforeach; ?>
</div>

<div class="split">
    <section class="panel">
        <h2>Next upcoming shoots</h2>
        <?php if (!$upcoming): ?>
            <p>No upcoming shoots scheduled right now.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Event</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Invoice</th>
                </tr>
                <?php foreach ($upcoming as $b): ?>
                    <tr>
                        <td><?= h($b['BOOKINGDATE_FMT']) ?></td>
                        <td><?= h($b['EVENTNAME']) ?></td>
                        <td><?= h($b['CUSTOMERNAME']) ?></td>
                        <td><?= h($b['CUSTOMERPHONE'] ?: '-') ?></td>
                        <td><?= p_badge($b['INVOICESTATUS']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        <a class="btn" href="report.php">View full report</a>
    </section>

    <section class="panel">
        <h2>My profile</h2>
        <p><strong>Speciality:</strong><br><?= h($me['SPECIALITY'] ?: 'Not set yet') ?></p>
        <p><strong>Experience:</strong><br><?= $me['YEARSOFEXPERIENCE'] !== null ? h($me['YEARSOFEXPERIENCE']) . ' years' : 'Not set yet' ?></p>
        <p><strong>Supervised by:</strong><br><?= h($me['ADMINNAME'] ?: 'Admin') ?></p>
        <a class="btn" href="profile.php">Update profile</a>
    </section>
</div>

<?php p_page_end(); ?>