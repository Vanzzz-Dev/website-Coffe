<?php

$host       = 'localhost';
$user       = 'Kuro'; // Username PhpMyAdmin
$pass       = 'admin'; // Password PhpMyAdmin
$db_name    = 'kopi_shop'; // Nama Databes

$koneksi = new mysqli($host, $user, $pass, $db_name);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', '12345');
?>