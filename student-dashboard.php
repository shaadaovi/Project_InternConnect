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

$profile = $data['profile'];
$stats   = $data['stats'];

require_once __DIR__ . '/app/Views/Student/dashboard.php';