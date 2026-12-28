<?php
require '../includes/auth.php'; require '../includes/layout.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)$_POST['id'];
        if (isset($_POST['delete'])) {
            q('DELETE FROM PHOTOGRAPHER WHERE USERID = :id', ['id' => $id], false);
            q('DELETE FROM USERS WHERE USERID = :id', ['id' => $id]);
            done('photographers.php', 'Photographer deleted.');
        }
        $u = ['ic' => trim($_POST['ic']), 'n' => trim($_POST['name']), 'e' => trim($_POST['email']), 'ph' => trim($_POST['phone'])];
        $p = ['sp' => trim($_POST['speciality']), 'y' => (int)$_POST['years'], 'a' => $_SESSION['admin_id']];
        if ($id) {
            q('UPDATE USERS SET USERIC=:ic, USERNAME=:n, USEREMAIL=:e, USERPHONE=:ph WHERE USERID=:id', $u + ['id' => $id], false);
            q('UPDATE PHOTOGRAPHER SET SPECIALITY=:sp, YEARSOFEXPERIENCE=:y, ADMINID=:a WHERE USERID=:id', $p + ['id' => $id]);
        } else {
            $new = insert_id('INSERT INTO USERS (USERIC, USERNAME, USEREMAIL, USERPHONE, USERPASS) VALUES (:ic,:n,:e,:ph,:pw)', 'USERID',
                $u + ['pw' => password_hash($_POST['password'], PASSWORD_DEFAULT)]);
            q('INSERT INTO PHOTOGRAPHER (USERID, SPECIALITY, YEARSOFEXPERIENCE, ADMINID) VALUES (:id,:sp,:y,:a)', $p + ['id' => $new]);
        }
        done('photographers.php', 'Photographer saved.');
    } catch (RuntimeException $e) { done('photographers.php', friendly($e)); }
}
$s = $_GET['q'] ?? '';
$base = 'SELECT u.*, p.SPECIALITY, p.YEARSOFEXPERIENCE FROM PHOTOGRAPHER p JOIN USERS u ON u.USERID = p.USERID';
page_start('Photographers'); ?>
<form class="filters"><input name="q" placeholder="Search by name" value="<?= h($s) ?>"><button>Search</button><a class="btn" href="?edit=0">Add photographer</a></form>
<div class="split"><section class="panel"><table><tr><th>Name<th>Speciality<th>Years<th>Phone<th></tr>
<?php foreach (rows("$base WHERE LOWER(u.USERNAME) LIKE '%' || LOWER(:s) || '%' OR :s IS NULL ORDER BY u.USERNAME", ['s' => $s]) as $r)
    echo '<tr><td>' . h($r['USERNAME']) . '<td>' . h($r['SPECIALITY']) . '<td>' . h($r['YEARSOFEXPERIENCE']) . '<td>' . h($r['USERPHONE']) . "<td><a href=\"?edit={$r['USERID']}\">Edit</a>"; ?>
</table></section>

</div>

<?php if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $e = row("$base WHERE u.USERID = :id", ['id' => $id]) ?? [];
?>

<style>
    /* Modal overlay */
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

    /* Modal container */
    .photo-modal {
        width: 100%;
        max-width: 600px;
        margin: auto;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0,0,0,.12);
    }

    .modal .photo-modal {
        width: 100% !important;
        max-width: 600px !important;
        margin: auto;
        box-sizing: border-box;
    }

    /* Header */
    .photo-modal header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        border-bottom: 1px solid #eaeaea;
    }

    .photo-modal .icon {
        width: 48px;
        height: 48px;
        border: 1px solid #e5e5e5;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .photo-modal h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .photo-modal header small {
        display: block;
        margin-top: 5px;
        color: #777;
        font-size: 13px;
    }

    .photo-modal .x {
        margin-left: auto;
        align-self: flex-start;
        font-size: 25px;
        line-height: 1;
        color: #666;
        text-decoration: none;
    }

    /* Body */
    .photo-modal .body {
        padding: 20px;
    }

    .photo-modal .field {
        margin-bottom: 17px;
        min-width: 0;
    }

    .photo-modal label {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }

    /* Editable input fields */
    .photo-modal input,
    .photo-modal select {
        display: block;
        width: 100%;
        height: 43px;
        padding: 10px 13px;
        border: 1px solid #e2e2e2;
        border-radius: 10px;
        background: #fff;
        color: #333;
        font-size: 14px;
        box-sizing: border-box;
    }

    .photo-modal input:focus,
    .photo-modal select:focus {
        border-color: #176b4d;
        outline: none;
        box-shadow: 0 0 0 2px rgba(23,107,77,.10);
    }

    /* Two-column layout */
    .photo-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    /* Footer */
    .photo-modal footer {
        display: flex;
        gap: 12px;
        padding: 17px 20px;
        border-top: 1px solid #eaeaea;
        background: #fff;
    }

    .photo-modal footer button,
    .photo-modal footer a {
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

    .photo-modal .cancel-btn {
        background: #fff;
        color: #444;
        border: 1px solid #ddd;
    }

    .photo-modal .save-btn {
        background: #0c5d00;
        color: #fff;
        border: 1px solid #0c5d00;
    }

    .photo-modal .save-btn:hover {
        background: #094900;
    }

    .photo-modal .delete-btn {
        background: #fff;
        color: #dc2626;
        border: 1px solid #dc2626;
    }

    .photo-modal .delete-btn:hover {
        background: #fef2f2;
    }

    @media(max-width: 480px) {
        .photo-modal {
            max-width: 100%;
        }

        .photo-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<div class="modal">

    <form method="post" class="photo-modal">

        <!-- Header -->
        <header>
            <span class="icon">📷</span>

            <div>
                <h2>
                    <?= $id ? 'Edit Photographer' : 'Add Photographer' ?>
                </h2>

                <small>
                    <?= $id
                        ? 'Update photographer information and details.'
                        : 'Enter the details to register a new photographer.' ?>
                </small>
            </div>

            <a class="x" href="photographers.php" aria-label="Close">
                &times;
            </a>
        </header>

        <!-- Body -->
        <div class="body">

            <?= token() ?>

            <input type="hidden" name="id" value="<?= $id ?>">

            <!-- Name and IC -->
            <div class="photo-row">

                <div class="field">
                    <?php field('Name', 'name', $e['USERNAME'] ?? ''); ?>
                </div>

                <div class="field">
                    <?php field('IC / Passport', 'ic', $e['USERIC'] ?? ''); ?>
                </div>

            </div>

            <!-- Email and Phone -->
            <div class="photo-row">

                <div class="field">
                    <?php field('Email', 'email', $e['USEREMAIL'] ?? '', 'email'); ?>
                </div>

                <div class="field">
                    <?php field('Phone', 'phone', $e['USERPHONE'] ?? ''); ?>
                </div>

            </div>

            <!-- Password (Add only) -->
            <?php if (!$id) { ?>
                <div class="field">
                    <?php field('Password', 'password', '', 'password', 'minlength="8" required'); ?>
                </div>
            <?php } ?>

            <!-- Speciality and Experience -->
            <div class="photo-row">

                <div class="field">
                    <?php field('Speciality', 'speciality', $e['SPECIALITY'] ?? ''); ?>
                </div>

                <div class="field">
                    <?php field(
                        'Years of Experience',
                        'years',
                        $e['YEARSOFEXPERIENCE'] ?? '',
                        'number',
                        'min="0" required'
                    ); ?>
                </div>

            </div>

        </div>

        <!-- Footer -->
        <footer>

            <?php if ($id) { ?>
                <button
                    type="submit"
                    name="delete"
                    value="1"
                    class="delete-btn"
                    formnovalidate
                    onclick="return confirm('Are you sure you want to delete this photographer?')">
                    Delete
                </button>
            <?php } ?>

            <button type="submit" class="save-btn">
                <?= $id ? 'Save Changes' : 'Add Photographer' ?>
            </button>

        </footer>

    </form>

</div>

<?php } ?>


<?php page_end();
