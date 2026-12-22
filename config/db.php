<?php
// Change these to match your Oracle setup
const DB_USER = 'PHOTOGRAPHY';
const DB_PASS = 'oracle';
const DB_CONN = 'localhost/FREEPDB1';   // use localhost/XE for 11g

function db() {
    static $c;
    if (!$c) $c = oci_pconnect(DB_USER, DB_PASS, DB_CONN, 'AL32UTF8') ?: exit('Cannot connect to Oracle. Check config/db.php');
    return $c;
}
// Binds are :named. Pass $commit = false inside a transaction.
function q($sql, $binds = [], $commit = true) {
    $s = oci_parse(db(), $sql);
    foreach ($binds as $k => $v) oci_bind_by_name($s, ":$k", $binds[$k]);
    if (!@oci_execute($s, $commit ? OCI_COMMIT_ON_SUCCESS : OCI_NO_AUTO_COMMIT)) {
        $e = oci_error($s);
        oci_rollback(db());
        throw new RuntimeException($e['message']);
    }
    return $s;
}
function rows($sql, $binds = []) {
    $s = q($sql, $binds);
    oci_fetch_all($s, $r, 0, -1, OCI_FETCHSTATEMENT_BY_ROW + OCI_ASSOC);
    return $r;
}
function row($sql, $binds = []) { return rows($sql, $binds)[0] ?? null; }
function val($sql, $binds = []) { $r = row($sql, $binds); return $r ? reset($r) : null; }
// Insert and return the generated identity value
function insert_id($sql, $col, $binds) {
    $s = oci_parse(db(), "$sql RETURNING $col INTO :newid");
    foreach ($binds as $k => $v) oci_bind_by_name($s, ":$k", $binds[$k]);
    oci_bind_by_name($s, ':newid', $id, 32);
    if (!@oci_execute($s, OCI_NO_AUTO_COMMIT)) {
        $e = oci_error($s);
        oci_rollback(db());
        throw new RuntimeException($e['message']);
    }
    return $id;
}
