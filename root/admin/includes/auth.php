<?php
session_start();
// Jika tidak ada session 'admin_id' atau 'logged_in', tendang balik ke login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>