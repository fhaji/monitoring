<?php
session_start();

$do = isset($_REQUEST['do']) ? trim($_REQUEST['do'], '/') : '';
$opsi = explode('/', $do)[0];

define('PUB_DIR', __DIR__ . '/');

if ($opsi === '') {
    require PUB_DIR . 'login.php';
    exit;
}

$namafile = PUB_DIR . $opsi . '.php';

if (file_exists($namafile)) {
    require $namafile;
} else {
    require PUB_DIR . 'error.php';
}
