<?php

session_start();

if (empty($_SESSION['logged_in']) || ($_SESSION['role'] ?? '') !== 'faculty') {
    header("Location: View/login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/FacultyController.php';

$database = new Database();
$controller = new FacultyController($database->connect());

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        die('Invalid form submission.');
    }

    $errors = $controller->update($_SESSION['user_id']);

    if (!$errors) {
        header("Location: faculty-profile.php?saved=1");
        exit;
    }
}

$profile = $controller->profile($_SESSION['user_id']);

require_once __DIR__ . '/app/Views/Faculty/profile.php';
