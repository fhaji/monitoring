<?php
$baseDir = "/home/download-tools/";

if (!isset($_GET['file'])) {
    die("File tidak ditemukan");
}

$file = realpath($baseDir . $_GET['file']);

if ($file === false || strpos($file, realpath($baseDir)) !== 0) {
    die("Akses ditolak");
}

if (!file_exists($file)) {
    die("File tidak ada");
}

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($file) . "\"");
header("Content-Length: " . filesize($file));

readfile($file);
exit;
