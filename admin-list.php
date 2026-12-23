<?php

session_start();

// Check administrator authentication.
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

// Generate CSRF token.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

$database = new Database();
$db = $database->connect();

$adminController = new AdminController($db);

// Load administrators.
$admins = $adminController->index();

// Find the logged-in administrator's record.
$currentAdminId = null;

foreach ($admins as $admin) {
    if ((int) $admin['user_id'] === (int) $_SESSION['user_id']) {
        $currentAdminId = $admin['user_id'];
        break;
    }
}

// Load the view.
require_once __DIR__ . '/app/Views/Admin/admin-list.php';

?>
