<?php
// admin/auth.php — Include at top of every admin page
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php'); exit;
}
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
