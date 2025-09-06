<?php
session_start();

// kalau belum login, lempar ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// cegah cache browser
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies
?>
