<?php
require '../includes/auth.php';
if (empty($_SESSION['customer_id'])) { header('Location: ../login.php'); exit; }

$customerId = (int)$_SESSION['customer_id'];
$invoiceQuery = "SELECT i.INVOICEID, i.BOOKINGID, i.EQUIPMENTRENTALID, i.TOTALAMOUNT, i.INVOICESTATUS,
    TO_CHAR(i.INVOICEDATE, 'DD Mon YYYY') AS IDATE,
    CASE WHEN i.BOOKINGID IS NOT NULL THEN 'Booking' ELSE 'Rental' END AS KIND, e.EVENTNAME
    FROM INVOICE i
    LEFT JOIN BOOKING b ON b.BOOKINGID = i.BOOKINGID
    LEFT JOIN EVENT e ON e.EVENTID = b.EVENTID
    LEFT JOIN EQUIPMENT_RENTAL r ON r.EQUIPMENTRENTALID = i.EQUIPMENTRENTALID
    WHERE COALESCE(b.CUSTID, r.CUSTID) = :customer_id";
$invoices = rows("$invoiceQuery ORDER BY i.INVOICEID DESC", ['customer_id' => $customerId]);

$selected = null;
$viewId = filter_input(INPUT_GET, 'view', FILTER_VALIDATE_INT);
if ($viewId !== false && $viewId !== null && $viewId > 0) {
    $selected = row("$invoiceQuery AND i.INVOICEID = :invoice_id", [
        'customer_id' => $customerId,
        'invoice_id' => $viewId
    ]);
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Invoices | FiftyFilter</title><link rel="stylesheet" href="../css/style.css"></head>
<body class="home">
<header class="top"><a class="brand" href="index.php">FiftyFilter</a>
<div><a href="index.php">Home</a><a href="../index.php#sessions">Book Session</a><a href="../index.php#gear">Rent Equipment</a><a href="invoices.php">My Invoice</a><a class="btn" href="../logout.php">Log out</a></div></header>

<main class="wrap"><h1>My Invoices</h1>
<p>Welcome, <?= h($_SESSION['customer_name']) ?>. Your invoices are listed below.</p>
<section class="panel"><table><thead><tr><th>Invoice ID</th><th>Booking or session</th><th>Invoice date</th><th>Service</th><th>Total</th><th>Payment status</th><th></th></tr></thead><tbody>
<?php foreach ($invoices as $invoice) {
    $isBooking = $invoice['KIND'] === 'Booking';
    $reference = $isBooking ? 'Booking #' . $invoice['BOOKINGID'] : 'Rental #' . $invoice['EQUIPMENTRENTALID'];
    $service = $isBooking
        ? 'Photography session' . ($invoice['EVENTNAME'] ? ': ' . $invoice['EVENTNAME'] : '')
        : 'Equipment rental';
?>
<tr><td>INV-<?= h($invoice['INVOICEID']) ?></td>
<td><?= h($reference) ?></td><td><?= h($invoice['IDATE']) ?></td>
<td><?= h($service) ?></td><td>RM <?= number_format((float)$invoice['TOTALAMOUNT'], 2) ?></td>
<td><?= badge($invoice['INVOICESTATUS']) ?></td>
<td><a href="?view=<?= h($invoice['INVOICEID']) ?>#invoice-details">View invoice details</a></td></tr>
<?php } if (!$invoices) { ?>
<tr><td colspan="7">You do not have any invoices yet.</td></tr>
<?php } ?></tbody></table></section>

<?php if ($selected) {
    $isBooking = $selected['KIND'] === 'Booking';
    $reference = $isBooking ? 'Booking #' . $selected['BOOKINGID'] : 'Rental #' . $selected['EQUIPMENTRENTALID'];
    $service = $isBooking
        ? 'Photography session' . ($selected['EVENTNAME'] ? ': ' . $selected['EVENTNAME'] : '')
        : 'Equipment rental';
?>
<section id="invoice-details" class="panel" style="margin-top:18px">
<h2>Invoice INV-<?= h($selected['INVOICEID']) ?></h2>
<p><b>Booking or session:</b> <?= h($reference) ?></p>
<p><b>Invoice date:</b> <?= h($selected['IDATE']) ?></p>
<p><b>Service:</b> <?= h($service) ?></p>
<p><b>Total:</b> RM <?= number_format((float)$selected['TOTALAMOUNT'], 2) ?></p>
<p><b>Payment status:</b> <?= badge($selected['INVOICESTATUS']) ?></p>
<button type="button" onclick="window.print()">Print or save as PDF</button>
</section>
<?php } ?>
</main>
<footer>FiftyFilter</footer>
</body></html>
