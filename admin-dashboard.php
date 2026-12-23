<?php

session_start();
// Initialize CSRF token for the authenticated session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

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

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

// Connect to database.
$database = new Database();
$db = $database->connect();

// Initialize controller.
$adminController = new AdminController($db);

// Get dashboard statistics.
$stats = $adminController->dashboard();

// Load dashboard view.
require_once __DIR__ . '/app/Views/Admin/dashboard.php';

?>
