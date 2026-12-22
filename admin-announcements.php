<?php

session_start();

if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: View/login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

$database = new Database();
$db = $database->connect();

$adminController = new AdminController($db);

$announcements = $adminController->announcements();

require_once __DIR__ . '/app/Views/Admin/announcements.php';

?>