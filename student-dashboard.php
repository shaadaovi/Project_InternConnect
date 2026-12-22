<?php

session_start();

// Only a logged-in student may open this page.
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'student'
) {
    header("Location: View/login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/StudentController.php';

$database = new Database();
$studentController = new StudentController($database->connect());

$data = $studentController->dashboard($_SESSION['user_id']);

if ($data === null) {
    header("Location: student-logout.php");
    exit;
}

// Cookie: show the time of the previous visit, then store the current one
$lastVisit = $_COOKIE['student_last_visit'] ?? '';

setcookie('student_last_visit', date('d M Y, h:i A'), [
    'expires'  => time() + (30 * 24 * 60 * 60),
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

$profile = $data['profile'];
$stats   = $data['stats'];

require_once __DIR__ . '/app/Views/Student/dashboard.php';