<?php

// Shared start-up code for every logged-in student page:
// session, student-only guard, CSRF token, database and controller.

session_start();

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

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Controllers/StudentController.php';

$database = new Database();
$studentController = new StudentController($database->connect());

$userId    = $_SESSION['user_id'];
$studentId = $studentController->studentId($userId);

if (!$studentId) {
    header("Location: student-logout.php");
    exit;
}

function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function fieldError($errors, $field)
{
    if (isset($errors[$field])) {
        echo '<p class="field-error">' . e($errors[$field]) . '</p>';
    }
}

// One-time message that survives a redirect
function setFlash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}