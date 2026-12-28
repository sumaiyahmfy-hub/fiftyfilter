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

<form class="filters">
    <input name="q" placeholder="Search by customer" value="<?= h($f['q']) ?>">
    <?php select('type', ['Booking' => 'Booking', 'Rental' => 'Rental'], $f['type'], 'All types');
    select('status', ['Paid' => 'Paid', 'Unpaid' => 'Unpaid'], $f['status'], 'All statuses'); ?><button>Search</button>
</form>
<div class="split">
    <section class="panel"><table><tr><th>Invoice<th>Customer<th>For<th>Date<th>Total<th>Status</tr>
        <?php foreach (rows("$base $where ORDER BY INVOICEID DESC", $b) as $r)
            echo "<tr><td><a href=\"?view={$r['INVOICEID']}\">INV-{$r['INVOICEID']}</a><td>" . h($r['USERNAME']) . '<td>' . h(trim("{$r['KIND']} {$r['EVENTNAME']}")) . '<td>' . $r['IDATE'] . '<td>RM ' . number_format((float)$r['TOTALAMOUNT'], 2) . '<td>' . badge($r['INVOICESTATUS']); ?>
        </table>
    </section>
</div>
<?php if ($v = row("$base WHERE INVOICEID = :id", ['id' => (int)($_GET['view'] ?? 0)])) {$unpaid = $v['INVOICESTATUS'] !== 'Paid'; ?>
<style>
    .modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
        background: rgba(0, 0, 0, .35);
    }

    .inv {
        width: 100%;
        max-width: 600px;
        margin: auto;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0,0,0,.12);
    }

    /* Header */
    .inv header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        border-bottom: 1px solid #eaeaea;
    }

    .inv .icon {
        width: 48px;
        height: 48px;
        border: 1px solid #e5e5e5;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .inv h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .inv header small {
        display: block;
        margin-top: 5px;
        color: #777;
        font-size: 13px;
    }

    .inv .x {
        margin-left: auto;
        align-self: flex-start;
        font-size: 25px;
        line-height: 1;
        color: #666;
        text-decoration: none;
    }

    /* Body */
    .inv .body {
        padding: 20px;
    }

    .inv .field {
        margin-bottom: 17px;
    }

    .inv label {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }

    /* Disabled input boxes */
    .inv input[type="text"],
    .inv input[type="date"],
    .inv input[type="number"] {
        width: 100%;
        height: 43px;
        padding: 10px 13px;
        border: 1px solid #e2e2e2;
        border-radius: 10px;
        background: #f7f7f7;
        color: #555;
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
    }

    .inv input:disabled {
        opacity: 1;
        /* cursor: not-allowed; */
        -webkit-text-fill-color: #555;
    }

    /* Payment method */
    .inv select {
        display: block;
        width: 100%;
        height: 43px;
        margin-top: 0;
        padding: 10px 13px;
        border: 1px solid #e2e2e2;
        border-radius: 10px;
        background: #fff;
        font-size: 14px;
        box-sizing: border-box;
    }

    /* Payment history */
    .inv .payment-info {
        margin-top: 5px;
        padding: 13px;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        background: #fafafa;
    }

    .inv .payment-info strong {
        display: block;
        margin-bottom: 5px;
        font-size: 13px;
    }

    .inv .payment-info span {
        font-size: 13px;
        color: #666;
    }

    /* Footer */
    .inv footer {
        display: flex;
        gap: 12px;
        padding: 17px 20px;
        border-top: 1px solid #eaeaea;
        background: #fff;
        color: #333;
    }

    .inv footer button {
        flex: 1;
        height: 42px;
        margin: 0;
        border-radius: 10px;
        font-size: 14px;
        cursor: pointer;
    }

    .inv footer button[type="button"] {
        background: #fff;
        color: #444;
        border: 1px solid #ddd;
    }

    .inv footer button[type="submit"] {
        background: #0c5d00;
        color: #fff;
        border: 1px solid #0c5d00;
    }

    .inv footer button[type="submit"]:hover {
        background: #0c5d00;
    }

    @media(max-width: 480px) {
        .inv {
            max-width: 100%;
        }
    }

    @media print {
        .modal {
            position: static;
            background: none;
            padding: 0;
        }

        main > h1,
        .hi,
        .flash,
        .inv .x,
        .inv footer {
            display: none;
        }

        .inv {
            box-shadow: none;
        }
    }

    .field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    }

    .field-row .field {
        min-width: 0;
    }

    .inv-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px;
    border-bottom: 1px solid #eaeaea;
    }

    .inv-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }

    .invoice-status {
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .invoice-status.paid {
        background: #dcfce7;
        color: #15803d;
    }

    .invoice-status.unpaid {
        background: #fee2e2;
        color: #dc2626;
    }

    .inv-header .x {
        margin-left: 0;
    }

    .field-row input {
    font-size: 13px;
    min-width: 0;
    width: 100%;
    box-sizing: border-box; 
    }   
</style>

<div class="modal">
<section class="inv">

    <!-- Header -->
    <header class="inv-header">
        <div class="inv-heading">
            <span class="icon">🧾</span>
            <div>
                <h2>INV-<?= $v['INVOICEID'] ?> Details</h2>
                <small>Review invoice information and payment.</small>
            </div>
        </div>

        <div class="invoice-status <?= strtolower($v['INVOICESTATUS']) ?>">
            <?= h($v['INVOICESTATUS']) ?>
        </div>

        <a class="x" href="invoices.php" aria-label="Close">&times;</a>
    </header>

    <!-- Invoice Details -->
    <div class="body">

        <!-- <div class="field-row">
            <div class="field">
                <label>Invoice Number</label>
                <input type="text"
                    value="INV-<?= $v['INVOICEID'] ?>"
                    disabled>
            </div> -->

        <div class="field">
            <label>Customer Name</label>
            <input type="text"
                value="<?= h($v['USERNAME']) ?>"
                disabled>
        </div>
        <!-- </div> -->

        <div class="field-row">
            <div class="field">
                <label>Invoice For</label>
                <input type="text"
                    value="<?= h(trim("{$v['KIND']} {$v['EVENTNAME']}")) ?>"
                    disabled>
            </div>

            <div class="field">
                <label>Invoice Date</label>
                <input type="text"
                    value="<?= h($v['IDATE']) ?>"
                    disabled>
            </div>
        </div>

        <!-- <div class="field">
            <label>Invoice Status</label>
            <input type="text"
                value="<?= h($v['INVOICESTATUS']) ?>"
                disabled>
        </div> -->

        <div class="field-row">
            <div class="field">
                <label>Total Amount (RM)</label>
                <input type="text"
                    value="<?= number_format((float)$v['TOTALAMOUNT'], 2) ?>"
                    disabled>
            </div>

            <!-- Previous Payment Information -->
            <?php
            $payments = rows(
                'SELECT PAYMENTMETHOD, PAYMENTSTATUS
                FROM PAYMENT WHERE INVOICEID=:id',
                ['id' => $v['INVOICEID']]
            );

            foreach ($payments as $p) {
            ?>
            <div class="field">
                <label>Payment Method</label>
                <input type="text"
                    value="<?= h($p['PAYMENTMETHOD']) ?>"
                    disabled>
            </div>
        </div>

        <!-- <div class="field">
            <label>Payment Status</label>
            <input type="text"
                value="<?= h($p['PAYMENTSTATUS']) ?>"
                disabled>
        </div> -->
        <?php } ?>

        <!-- Payment Method Selection -->
        <?php if ($unpaid) { ?>

            <form method="post" id="pay">
                <?= token() ?>

                <input type="hidden"
                    name="id"
                    value="<?= $v['INVOICEID'] ?>">

                <div class="field">
                    <label>Payment Method</label>

                    <?php select('method', $methods, ''); ?>
                </div>
            </form>

        <?php } ?>

    </div>

    <!-- Footer -->
    <footer>
        <button type="button"
            onclick="window.print()">
            Save as PDF
        </button>

        <?php if ($unpaid) { ?>
            <button type="submit" form="pay">
                Mark as Paid
            </button>
        <?php } ?>
    </footer>

</section>
</div>
<?php } ?>
<?php page_end();