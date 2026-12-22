<?php
session_start();
require __DIR__ . '/../config/db.php';
$_SESSION['token'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Session expired. Go back and reload.');

function h($v) { return htmlspecialchars((string)$v); }
function token() { return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }
function require_admin() { if (empty($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; } }
function done($page, $msg) { $_SESSION['flash'] = $msg; header("Location: $page"); exit; }
function friendly($e) {
    $m = $e->getMessage();
    if (str_contains($m, 'ORA-02292')) return 'Cannot delete: other records still use this item.';
    if (str_contains($m, 'ORA-00001')) return 'That email or IC number is already registered.';
    return $m;
}
function field($label, $name, $value = '', $type = 'text', $extra = 'required') {
    echo "<label>$label<input type=\"$type\" name=\"$name\" value=\"" . h($value) . "\" $extra></label>";
}
function select($name, $options, $current, $blank = null) {
    echo "<select name=\"$name\">";
    if ($blank !== null) echo "<option value=\"\">$blank</option>";
    foreach ($options as $k => $text)
        echo '<option value="' . h($k) . '"' . ((string)$k === (string)$current ? ' selected' : '') . '>' . h($text) . '</option>';
    echo '</select>';
}
function badge($s) {
    $c = in_array($s, ['Available', 'Paid', 'Success']) ? 'good' : (in_array($s, ['Out of stock', 'Unpaid']) ? 'bad' : '');
    return "<span class=\"badge $c\">" . h($s) . '</span>';
}
