<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)$_POST['id'];
        if (isset($_POST['delete'])) { q('DELETE FROM EVENT WHERE EVENTID = :id', ['id' => $id]); done('events.php', 'Event deleted.'); }
        $b = ['n' => trim($_POST['name']), 'p' => $_POST['price'], 'd' => trim($_POST['description'])];
        if ($id) q('UPDATE EVENT SET EVENTNAME=:n, EVENTPRICE=:p, EVENTDESC=:d WHERE EVENTID=:id', $b + ['id' => $id]);
        else q('INSERT INTO EVENT (EVENTNAME, EVENTPRICE, EVENTDESC) VALUES (:n,:p,:d)', $b);
        done('events.php', 'Event saved.');
    } catch (RuntimeException $e) { done('events.php', friendly($e)); }
}
$s = $_GET['q'] ?? '';
page_start('Events'); ?>
<form class="filters"><input name="q" placeholder="Search by name" value="<?= h($s) ?>"><button>Search</button><a class="btn" href="?edit=0">Add event</a></form>
<div class="split"><section class="panel"><table><tr><th>Name<th>Description<th>Price (RM)<th></tr>
<?php foreach (rows("SELECT * FROM EVENT WHERE LOWER(EVENTNAME) LIKE '%' || LOWER(:s) || '%' OR :s IS NULL ORDER BY EVENTNAME", ['s' => $s]) as $r)
    echo '<tr><td>' . h($r['EVENTNAME']) . '<td>' . h($r['EVENTDESC']) . '<td>' . number_format((float)$r['EVENTPRICE'], 2) . "<td><a href=\"?edit={$r['EVENTID']}\">Edit</a>"; ?>
</table></section>

</div>

<?php if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $e = row('SELECT * FROM EVENT WHERE EVENTID = :id', ['id' => $id]) ?? [];
?>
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
    background: rgba(0,0,0,.35);
}

.modal .event-modal {
    width: 100% !important;
    max-width: 800px !important;
    margin: auto;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(0,0,0,.12);
    box-sizing: border-box;
}

.event-modal header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    border-bottom: 1px solid #eaeaea;
}

.event-modal .icon {
    width: 48px;
    height: 48px;
    border: 1px solid #e5e5e5;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 22px;
    flex-shrink: 0;
}

.event-modal h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

.event-modal header small {
    display: block;
    margin-top: 5px;
    color: #777;
    font-size: 13px;
}

.event-modal .x {
    margin-left: auto;
    font-size: 25px;
    line-height: 1;
    color: #666;
    text-decoration: none;
}

.event-modal .body {
    padding: 20px;
}

.event-modal .field {
    margin-bottom: 17px;
    min-width: 0;
}

.event-modal label {
    display: block;
    margin-bottom: 7px;
    font-size: 14px;
    font-weight: 500;
    color: #333;
}

.event-modal input,
.event-modal textarea {
    display: block;
    width: 100%;
    padding: 10px 13px;
    border: 1px solid #e2e2e2;
    border-radius: 10px;
    background: #fff;
    color: #333;
    font-size: 14px;
    box-sizing: border-box;
}

.event-modal input {
    height: 43px;
}

.event-modal textarea {
    min-height: 120px;
    resize: vertical;
}

.event-modal input:focus,
.event-modal textarea:focus {
    border-color: #176b4d;
    outline: none;
    box-shadow: 0 0 0 2px rgba(23,107,77,.10);
}

.event-modal footer {
    display: flex;
    gap: 12px;
    padding: 17px 20px;
    border-top: 1px solid #eaeaea;
    background: #fff;
}

.event-modal footer button,
.event-modal footer a {
    flex: 1;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    box-sizing: border-box;
}

.event-modal .cancel-btn {
    background: #fff;
    color: #444;
    border: 1px solid #ddd;
}

.event-modal .save-btn {
    background: #0c5d00;
    color: #fff;
    border: 1px solid #0c5d00;
}

.event-modal .save-btn:hover {
    background: #094900;
}

.event-modal .delete-btn {
    background: #fff;
    color: #dc2626;
    border: 1px solid #dc2626;
}

.event-modal .delete-btn:hover {
    background: #fef2f2;
}

@media(max-width:480px) {
    .modal .event-modal {
        max-width: 100% !important;
    }
}

.event-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: start;
}

.event-left {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.event-right {
    min-width: 0;
}

.event-right textarea {
    height: 220px;
    overflow-y: auto;
    resize: vertical;
}

@media(max-width:600px) {
    .event-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="modal">
    <form method="post" class="event-modal">

        <header>
            <div class="icon">🎉</div>
            <div>
                <h2><?= $id ? 'Edit Event' : 'Add Event' ?></h2>
                <small><?= $id ? 'Update the event information below.' : 'Enter the details to create a new event.' ?></small>
            </div>
            <a href="events.php" class="x">&times;</a>
        </header>

        <div class="body">
            <?= token() ?>
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="event-layout">

                <div class="event-left">
                    <div class="field">
                        <?php field('Event Name', 'name', $e['EVENTNAME'] ?? ''); ?>
                    </div>

                    <div class="field">
                        <?php field('Price (RM)', 'price', $e['EVENTPRICE'] ?? '', 'number', 'min="0" step="0.01" required'); ?>
                    </div>
                </div>

                <div class="event-right">
                    <div class="field">
                        <?php field('Description', 'description', $e['EVENTDESC'] ?? '', 'text', 'maxlength="500"'); ?>
                    </div>
                </div>

            </div>
        </div>

        <footer>

            <?php if ($id) { ?>
                <button type="submit" name="delete" value="1"
                    class="delete-btn" formnovalidate
                    onclick="return confirm('Are you sure you want to delete this event?')">
                    Delete
                </button>
            <?php } ?>

            <button type="submit" class="save-btn">
                <?= $id ? 'Save Changes' : 'Add Event' ?>
            </button>
        </footer>

    </form>
</div>
<?php } ?>

<?php page_end(); ?>
