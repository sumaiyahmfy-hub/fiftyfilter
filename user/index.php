<?php
require '../includes/auth.php';
if (empty($_SESSION['customer_id'])) {
    header('Location: ../login.php');
    exit;
}
require 'layout.php';

$events = rows('SELECT EVENTID, EVENTNAME, EVENTDESC, EVENTPRICE FROM EVENT ORDER BY EVENTPRICE');
$equipment = rows(
    "SELECT EQUIPMENTID, EQUIPMENTNAME, EQUIPMENTTYPE, RENTALPRICE
     FROM EQUIPMENT
     WHERE EQUIPMENTSTATUS = :status AND EQUIPMENTQTY > 0
     ORDER BY EQUIPMENTNAME",
    ['status' => 'Available']
);

customer_page_start('Customer home', 'index.php');
?>
<section class="customer-hero panel">
    <div>
        <p class="eyebrow">FIFTYFILTER | PHOTOGRAPHY, YOUR WAY</p>
        <h2>Make room for the moments that matter.</h2>
        <p>Book a photographer for your next occasion or rent the equipment you need to bring your own vision to life.</p>
        <div class="customer-quick-links">
            <a class="btn" href="bookings.php">Book a session</a>
            <a class="btn ghost" href="rentals.php">Rent equipment</a>
        </div>
    </div>
    <div class="hero-art" role="img" aria-label="Illustration of a camera and framed photograph">
        <svg viewBox="0 0 320 220" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="28" y="24" width="264" height="172" rx="18" fill="#ffffff" opacity=".8"/>
            <rect x="48" y="44" width="126" height="132" rx="10" fill="#d8f0e9"/>
            <circle cx="110" cy="93" r="22" fill="#f3c77a"/>
            <path d="M58 157l34-39 24 24 18-21 32 36H58z" fill="#68a994"/>
            <path d="M194 89h54a13 13 0 0 1 13 13v37a13 13 0 0 1-13 13h-54a13 13 0 0 1-13-13v-37a13 13 0 0 1 13-13z" fill="#14231f"/>
            <path d="M204 78h28l9 11h-46z" fill="#0f6b5c"/>
            <circle cx="221" cy="120" r="23" fill="#d8f0e9"/>
            <circle cx="221" cy="120" r="14" fill="#0f6b5c"/>
            <circle cx="221" cy="120" r="7" fill="#14231f"/>
        </svg>
    </div>
</section>

<section class="wrap" style="padding: 8px 0 24px">
    <h2>Quick access</h2>
    <div class="grid">
        <article class="card">
            <h3>Book a photography session</h3>
            <p>Find a session for your event and make your next gathering memorable.</p>
            <a href="bookings.php">Explore session booking</a>
        </article>
        <article class="card">
            <h3>Rent photography equipment</h3>
            <p>Browse available gear for your next shoot.</p>
            <a href="rentals.php">Explore equipment rental</a>
        </article>
        <article class="card">
            <h3>Keep track of invoices</h3>
            <p>Review invoice dates, service details, totals and payment status.</p>
            <a href="invoices.php">View my invoices</a>
        </article>
    </div>
</section>

<section class="wrap band" style="margin: 0 -32px; padding: 32px">
    <h2>Photography sessions</h2>
    <p class="service-note">A selection of services currently listed in FiftyFilter.</p>
    <div class="grid">
        <?php foreach ($events as $event) { ?>
            <article class="card">
                <h3><?= h($event['EVENTNAME']) ?></h3>
                <p><?= h($event['EVENTDESC']) ?></p>
                <p><b>RM <?= number_format((float)$event['EVENTPRICE'], 2) ?></b></p>
                <a href="bookings.php">Book this session</a>
            </article>
        <?php } ?>
        <?php if (!$events) { ?>
            <p>No photography sessions are listed yet.</p>
        <?php } ?>
    </div>
</section>

<section class="wrap" style="padding-bottom: 8px">
    <h2>Equipment available to rent</h2>
    <div class="grid">
        <?php foreach ($equipment as $item) { ?>
            <article class="card">
                <p class="service-note"><?= h($item['EQUIPMENTTYPE']) ?></p>
                <h3><?= h($item['EQUIPMENTNAME']) ?></h3>
                <p><b>RM <?= number_format((float)$item['RENTALPRICE'], 2) ?></b> / day</p>
                <a href="rentals.php">Rent equipment</a>
            </article>
        <?php } ?>
        <?php if (!$equipment) { ?>
            <p>No equipment is currently available to rent.</p>
        <?php } ?>
    </div>
</section>
<?php customer_page_end(); ?>
