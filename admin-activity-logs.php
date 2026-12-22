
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

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

// Connect to database.
$database = new Database();
$db = $database->connect();

// Initialize controller.
$adminController = new AdminController($db);

// Retrieve activity logs.
$logs = $adminController->activityLogs(100);

// Load view.
require_once __DIR__ . '/app/Views/Admin/activity-logs.php';

?>
