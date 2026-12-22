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

// Load initial users.
$keyword = trim($_GET['search'] ?? '');

if ($keyword !== '') {
    $users = $adminController->search($keyword);
} else {
    $users = $adminController->users();
}

// Load the view.
require_once __DIR__ . '/app/Views/Admin/users.php';

?>