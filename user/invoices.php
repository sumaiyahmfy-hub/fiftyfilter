<?php
require '../includes/auth.php';
if (empty($_SESSION['customer_id'])) {
    header('Location: ../login.php');
    exit;
}
require 'layout.php';

$customerId = (int)$_SESSION['customer_id'];
$invoiceQuery = "
    SELECT i.INVOICEID, i.BOOKINGID, i.EQUIPMENTRENTALID, i.TOTALAMOUNT,
           i.INVOICESTATUS, TO_CHAR(i.INVOICEDATE, 'DD Mon YYYY') AS IDATE,
           CASE WHEN i.BOOKINGID IS NOT NULL THEN 'Photography session'
                ELSE 'Equipment rental' END AS SERVICE_TYPE,
           CASE WHEN i.BOOKINGID IS NOT NULL
                THEN 'Booking #' || TO_CHAR(i.BOOKINGID)
                ELSE 'Rental #' || TO_CHAR(i.EQUIPMENTRENTALID) END AS SERVICE_REFERENCE,
           CASE WHEN i.BOOKINGID IS NOT NULL
                THEN COALESCE(e.EVENTNAME, 'Photography session')
                ELSE 'Equipment rental' END AS SERVICE_NAME,
           e.EVENTDESC AS SERVICE_DESCRIPTION
    FROM INVOICE i
    LEFT JOIN BOOKING b ON b.BOOKINGID = i.BOOKINGID
    LEFT JOIN EVENT e ON e.EVENTID = b.EVENTID
    LEFT JOIN EQUIPMENT_RENTAL r ON r.EQUIPMENTRENTALID = i.EQUIPMENTRENTALID";
$customerFilter = ' WHERE COALESCE(b.CUSTID, r.CUSTID) = :customer_id';
$invoices = rows(
    "$invoiceQuery $customerFilter ORDER BY i.INVOICEDATE DESC, i.INVOICEID DESC",
    ['customer_id' => $customerId]
);

$selectedInvoice = null;
$invalidInvoiceId = false;
if (isset($_GET['view'])) {
    $rawInvoiceId = $_GET['view'];
    $invoiceId = is_string($rawInvoiceId)
        ? filter_var($rawInvoiceId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;
    if ($invoiceId === false) {
        $invalidInvoiceId = true;
    } else {
        $selectedInvoice = row(
            "$invoiceQuery WHERE i.INVOICEID = :invoice_id
             AND COALESCE(b.CUSTID, r.CUSTID) = :customer_id",
            ['invoice_id' => $invoiceId, 'customer_id' => $customerId]
        );
        if (!$selectedInvoice) {
            http_response_code(404);
        }
    }
}

customer_page_start('My Invoices', 'invoices.php');
?>
<?php if ($invalidInvoiceId) { ?>
    <p class="flash">The invoice number is invalid.</p>
<?php } ?>

<section class="panel invoice-list">
    <h2>Invoice history</h2>
    <table>
        <thead>
            <tr>
                <th scope="col">Invoice</th>
                <th scope="col">Booking / rental reference</th>
                <th scope="col">Service</th>
                <th scope="col">Invoice date</th>
                <th scope="col">Total</th>
                <th scope="col">Payment status</th>
                <th scope="col">Details</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($invoices as $invoice) { ?>
                <tr>
                    <td>INV-<?= h($invoice['INVOICEID']) ?></td>
                    <td><?= h($invoice['SERVICE_REFERENCE']) ?></td>
                    <td><?= h($invoice['SERVICE_NAME']) ?></td>
                    <td><?= h($invoice['IDATE']) ?></td>
                    <td>RM <?= number_format((float)$invoice['TOTALAMOUNT'], 2) ?></td>
                    <td><?= badge($invoice['INVOICESTATUS']) ?></td>
                    <td><a href="?view=<?= rawurlencode((string)$invoice['INVOICEID']) ?>#invoice-details">View invoice</a></td>
                </tr>
            <?php } ?>
            <?php if (!$invoices) { ?>
                <tr><td colspan="7">You don't have any invoices yet.</td></tr>
            <?php } ?>
        </tbody>
    </table>
</section>

<?php if (isset($_GET['view']) && !$invalidInvoiceId) { ?>
    <?php if ($selectedInvoice) { ?>
        <section class="panel invoice-detail" id="invoice-details">
            <div class="customer-quick-links print-hide" style="justify-content: space-between; align-items: center">
                <h2>INV-<?= h($selectedInvoice['INVOICEID']) ?> details</h2>
                <button type="button" onclick="window.print()">Print / Save as PDF</button>
            </div>
            <dl>
                <dt>Invoice ID</dt>
                <dd>INV-<?= h($selectedInvoice['INVOICEID']) ?></dd>
                <dt>Booking / rental reference</dt>
                <dd><?= h($selectedInvoice['SERVICE_REFERENCE']) ?></dd>
                <dt>Service</dt>
                <dd><?= h($selectedInvoice['SERVICE_TYPE']) ?>: <?= h($selectedInvoice['SERVICE_NAME']) ?></dd>
                <?php if (!empty($selectedInvoice['SERVICE_DESCRIPTION'])) { ?>
                    <dt>Service description</dt>
                    <dd><?= h($selectedInvoice['SERVICE_DESCRIPTION']) ?></dd>
                <?php } ?>
                <dt>Invoice date</dt>
                <dd><?= h($selectedInvoice['IDATE']) ?></dd>
                <dt>Total amount</dt>
                <dd>RM <?= number_format((float)$selectedInvoice['TOTALAMOUNT'], 2) ?></dd>
                <dt>Payment status</dt>
                <dd><?= badge($selectedInvoice['INVOICESTATUS']) ?></dd>
            </dl>
        </section>
    <?php } else { ?>
        <p class="flash">This invoice could not be found.</p>
    <?php } ?>
<?php } ?>
<?php customer_page_end(); ?>
