<?php
// Run once in the terminal: php setup_admin.php
if (PHP_SAPI !== 'cli') exit;
require 'config/db.php';
$id = insert_id('INSERT INTO USERS (USERNAME, USEREMAIL, USERPASS) VALUES (:n, :e, :p)', 'USERID',
    ['n' => 'Rosli', 'e' => 'admin@fiftyfilter.com', 'p' => password_hash('admin123', PASSWORD_DEFAULT)]);
q("INSERT INTO ADMIN (USERID, ADMINSTATUS) VALUES (:id, 'Active')", ['id' => $id]);
echo "Created admin@fiftyfilter.com / admin123\n";
