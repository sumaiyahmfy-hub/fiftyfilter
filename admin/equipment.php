<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
$types = array_combine($t = ['Camera', 'Lens', 'Lighting', 'Accessory'], $t);
$statuses = array_combine($s = ['Available', 'Out of stock', 'Maintenance'], $s);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)$_POST['id'];
        if (isset($_POST['delete'])) { q('DELETE FROM EQUIPMENT WHERE EQUIPMENTID = :id', ['id' => $id]); done('equipment.php', 'Equipment deleted.'); }
        $b = ['n' => trim($_POST['name']), 't' => $_POST['type'], 's' => $_POST['status'], 'd' => trim($_POST['description']),
              'qty' => (int)$_POST['qty'], 'price' => $_POST['price'], 'parent' => $_POST['parent'], 'a' => $_SESSION['admin_id']];
        if ($id) q('UPDATE EQUIPMENT SET EQUIPMENTNAME=:n, EQUIPMENTTYPE=:t, EQUIPMENTSTATUS=:s, EQUIPMENTDESC=:d, EQUIPMENTQTY=:qty, RENTALPRICE=:price, PARENTEQUIPMENTID=:parent, ADMINID=:a WHERE EQUIPMENTID=:id', $b + ['id' => $id]);
        else q('INSERT INTO EQUIPMENT (EQUIPMENTNAME, EQUIPMENTTYPE, EQUIPMENTSTATUS, EQUIPMENTDESC, EQUIPMENTQTY, RENTALPRICE, PARENTEQUIPMENTID, ADMINID) VALUES (:n,:t,:s,:d,:qty,:price,:parent,:a)', $b);
        done('equipment.php', 'Equipment saved.');
    } catch (RuntimeException $e) { done('equipment.php', friendly($e)); }
}
$f = ['q' => $_GET['q'] ?? '', 'type' => $_GET['type'] ?? '', 'status' => $_GET['status'] ?? ''];
$where = 'WHERE 1=1'; $b = [];
if ($f['q'] !== '') { $where .= " AND LOWER(EQUIPMENTNAME) LIKE '%' || LOWER(:s) || '%'"; $b['s'] = $f['q']; }
if ($f['type']) { $where .= ' AND EQUIPMENTTYPE = :t'; $b['t'] = $f['type']; }
if ($f['status']) { $where .= ' AND EQUIPMENTSTATUS = :st'; $b['st'] = $f['status']; }
page_start('Equipment report'); ?>

<form class="filters"><input name="q" placeholder="Search by name" value="<?= h($f['q']) ?>">
    <?php select('type', $types, $f['type'], 'All types'); select('status', $statuses, $f['status'], 'All statuses'); ?>
    <button>Search</button><a class="btn" href="?edit=0">Add equipment</a>
</form>

<div class="split">
    <section class="panel">
        <table><tr><th>Name<th>Type<th>Status<th>Qty<th>RM/day<th></tr>
        <?php foreach (rows("SELECT * FROM EQUIPMENT $where ORDER BY EQUIPMENTNAME", $b) as $r)
            echo '<tr><td>' . h($r['EQUIPMENTNAME']) . '<td>' . h($r['EQUIPMENTTYPE']) . '<td>' . badge($r['EQUIPMENTSTATUS']) . '<td>' . h($r['EQUIPMENTQTY']) . '<td>' . number_format((float)$r['RENTALPRICE'], 2) . "<td><a href=\"?edit={$r['EQUIPMENTID']}\">Edit</a>"; ?>
        </table>
    </section>
</div>

<?php if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $e = row(
        'SELECT * FROM EQUIPMENT WHERE EQUIPMENTID = :id',
        ['id' => $id]
    ) ?? [];

    $parents = array_column(
        rows(
            'SELECT EQUIPMENTID, EQUIPMENTNAME
             FROM EQUIPMENT WHERE EQUIPMENTID <> :id',
            ['id' => $id]
        ),
        'EQUIPMENTNAME',
        'EQUIPMENTID'
    );
?>

<div class="modal">
<form method="post" class="equip-modal">

    <!-- Header -->
    <header>
        <span class="icon">📷</span>

        <div>
            <h2><?= $id ? 'Edit Equipment' : 'Add Equipment' ?></h2>
            <small>
                <?= $id
                    ? 'Update equipment information and details.'
                    : 'Enter the details to add new equipment.' ?>
            </small>
        </div>

        <a class="x" href="equipment.php" aria-label="Close">
            &times;
        </a>
    </header>

    <!-- Body -->
    <div class="body">

        <?= token() ?>

        <input type="hidden" name="id" value="<?= $id ?>">

        <!-- Equipment Name and Type -->
        <div class="equip-row">

            <div class="field">
                <label>Equipment Name</label>
                <input type="text"
                    name="name"
                    value="<?= h($e['EQUIPMENTNAME'] ?? '') ?>"
                    placeholder="Enter equipment name"
                    required>
            </div>

            <div class="field">
                <label>Equipment Type</label>
                <?php select(
                    'type',
                    $types,
                    $e['EQUIPMENTTYPE'] ?? ''
                ); ?>
            </div>

        </div>

        <!-- Status and Quantity -->
        <div class="equip-row">

            <div class="field">
                <label>Equipment Status</label>
                <?php select(
                    'status',
                    $statuses,
                    $e['EQUIPMENTSTATUS'] ?? ''
                ); ?>
            </div>

            <div class="field">
                <label>Quantity</label>
                <input type="number"
                    name="qty"
                    value="<?= h($e['EQUIPMENTQTY'] ?? '') ?>"
                    min="0"
                    placeholder="Enter quantity"
                    required>
            </div>

        </div>

        <!-- Rental Price and Parent -->
        <div class="equip-row">

            <div class="field">
                <label>Rental Price per Day (RM)</label>
                <input type="number"
                    name="price"
                    value="<?= h($e['RENTALPRICE'] ?? '') ?>"
                    min="0"
                    step="0.01"
                    placeholder="0.00"
                    required>
            </div>

            <div class="field">
                <label>Part of</label>
                <?php select(
                    'parent',
                    $parents,
                    $e['PARENTEQUIPMENTID'] ?? '',
                    'None'
                ); ?>
            </div>

        </div>

        <!-- Description -->
        <div class="field">
            <label>Description</label>
            <textarea name="description"
                maxlength="500"
                placeholder="Enter equipment description"><?= h($e['EQUIPMENTDESC'] ?? '') ?></textarea>
        </div>

    </div>

    <!-- Footer -->
    <footer>

        <!-- <a href="equipment.php" class="btn cancel-btn">
            Cancel
        </a> -->

        <?php if ($id) { ?>
            <button type="submit"
                name="delete"
                value="1"
                class="delete-btn"
                formnovalidate
                onclick="return confirm('Are you sure you want to delete this equipment?')">
                Delete
            </button>
        <?php } ?>

        <button type="submit" class="save-btn">
            <?= $id ? 'Save Changes' : 'Add Equipment' ?>
        </button>

    </footer>

</form>
</div>

<?php } ?>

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

    .equip-modal {
        width: 100%;
        max-width: 600px;
        margin: auto;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0,0,0,.12);
    }
    .modal .equip-modal {
    width: 90% !important;
    max-width: 600px !important;
    min-width: 0;
    box-sizing: border-box;
    }   

    /* Header */
    .equip-modal header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        border-bottom: 1px solid #eaeaea;
    }

    .equip-modal .icon {
        width: 48px;
        height: 48px;
        border: 1px solid #e5e5e5;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .equip-modal h2 {
        margin: 0;
        font-size: 18px;
    }

    .equip-modal header small {
        display: block;
        margin-top: 5px;
        color: #777;
        font-size: 13px;
    }

    .equip-modal .x {
        margin-left: auto;
        font-size: 26px;
        color: #666;
        text-decoration: none;
    }

    /* Body */
    .equip-modal .body {
        padding: 20px;
    }

    .equip-modal .field {
        margin-bottom: 16px;
        min-width: 0;
    }

    .equip-modal label {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }

    .equip-modal input,
    .equip-modal select,
    .equip-modal textarea {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #e2e2e2;
        border-radius: 10px;
        background: #f7f7f7;
        font-size: 14px;
        color: #333;
    }

    .equip-modal textarea {
        resize: vertical;
        min-height: 85px;
    }

    /* Two-column layout */
    .equip-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    /* Footer */
    .equip-modal footer {
        display: flex;
        gap: 10px;
        padding: 17px 20px;
        border-top: 1px solid #eaeaea;
        background: #fff;
    }

    .equip-modal footer button,
    .equip-modal footer .btn {
        flex: 1;
        text-align: center;
        justify-content: center;
        margin: 0;
        padding: 11px;
        border-radius: 10px;
        font-size: 14px;
        cursor: pointer;
    }

    .equip-modal .save-btn {
        background: #16a34a;
        color: white;
        border: 1px solid #16a34a;
    }

    .equip-modal .save-btn:hover {
        background: #15803d;
    }

    .equip-modal .delete-btn {
        background: #eb4141;
        color: white;
        border: 1px solid #eb4141;
    }

    .equip-modal .delete-btn:hover {
        background: #b91c1c;
    }

    .equip-modal .cancel-btn {
        background: white;
        color: #444;
        border: 1px solid #ddd;
        text-decoration: none;
    }

    @media(max-width: 480px) {
        .equip-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

    .equip-modal input:not([type="hidden"]),
    .equip-modal select,
    .equip-modal textarea {
        background: #ffffff !important;
        color: #333333 !important;
        opacity: 1 !important;
        border: 1px solid #d1d5db;
    }
</style>

<!-- <div class="modal">
    <form method="post" class="panel"><h2><?= $id ? 'Edit' : 'Add' ?> equipment</h2><?= token() ?><input type="hidden" name="id" value="<?= $id ?>">
        <?php field('Name', 'name', $e['EQUIPMENTNAME'] ?? '');
        echo '<label>Type'; select('type', $types, $e['EQUIPMENTTYPE'] ?? ''); echo '</label><label>Status'; select('status', $statuses, $e['EQUIPMENTSTATUS'] ?? ''); echo '</label>';
        field('Description', 'description', $e['EQUIPMENTDESC'] ?? '', 'text', 'maxlength="500"');
        field('Quantity', 'qty', $e['EQUIPMENTQTY'] ?? '', 'number', 'min="0" required');
        field('Rental price per day (RM)', 'price', $e['RENTALPRICE'] ?? '', 'number', 'min="0" step="0.01" required');
        echo '<label>Part of'; select('parent', $parents, $e['PARENTEQUIPMENTID'] ?? '', 'None'); echo '</label>'; ?>
            <button>Save changes</button><?php if ($id) echo '<button name="delete" class="danger" formnovalidate>Delete</button>'; ?>
            <a class="btn ghost" href="equipment.php">Cancel</a>
    </form>
</div>-->

<?php page_end();
