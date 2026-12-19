<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

// Create database connection
$database = new Database();
$db = $database->connect();

// Initialize Admin Controller
$adminController = new AdminController($db);

// Retrieve administrator records
$admins = $adminController->index();

// Load Admin View
require_once __DIR__ . '/app/Views/Admin/admin-list.php';

?>
