<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: /dashboard/login.php");
    exit;
}

header("Location: /smokeping/");
exit;