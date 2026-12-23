<?php

session_start();

// Only a logged-in faculty member may open this page.
if (empty($_SESSION['logged_in']) || ($_SESSION['role'] ?? '') !== 'faculty') {
    header("Location: View/login.php");
    exit;
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/FacultyController.php';

$database = new Database();
$controller = new FacultyController($database->connect());
$profile = $controller->profile($_SESSION['user_id']);

if (!$profile) {
    header("Location: faculty-logout.php");
    exit;
}

// Cookie: show the previous visit, then store this one
$lastVisit = $_COOKIE['faculty_last_visit'] ?? '';

setcookie('faculty_last_visit', date('d M Y, h:i A'), [
    'expires'  => time() + 30 * 24 * 60 * 60,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

require_once __DIR__ . '/app/Views/Faculty/dashboard.php';
