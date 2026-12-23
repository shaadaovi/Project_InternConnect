<?php

// Shared by faculty pages: session guard, CSRF token and controller.
session_start();

if (empty($_SESSION['logged_in']) || ($_SESSION['role'] ?? '') !== 'faculty') {
    header("Location: View/login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Controllers/FacultyController.php';

$database = new Database();
$controller = new FacultyController($database->connect());
$profile = $controller->profile($_SESSION['user_id']);

if (!$profile) {
    header("Location: faculty-logout.php");
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function checkCsrf()
{
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        die('Invalid form submission.');
    }
}
