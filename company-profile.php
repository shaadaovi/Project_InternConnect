<?php
require_once __DIR__ . '/app/company-bootstrap.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        die('Invalid form submission.');
    }
    $errors = $controller->update($_SESSION['user_id']);
    if (!$errors) {
        $success = 'Profile updated.';
        $profile = $controller->profile($_SESSION['user_id']);
    }
}

require_once __DIR__ . '/app/Views/Company/profile.php';
