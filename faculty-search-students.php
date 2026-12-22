<?php

// AJAX endpoint: returns matching students as JSON (faculty only).
session_start();
header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['logged_in']) || ($_SESSION['role'] ?? '') !== 'faculty') {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in again.']);
    exit;
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/FacultyController.php';

$keyword = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

// Cookie: remember the last search for 30 days.
setcookie('faculty_last_search', $keyword, [
    'expires'  => time() + 30 * 24 * 60 * 60,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

$database = new Database();
$controller = new FacultyController($database->connect());

echo json_encode(['students' => $controller->searchStudents($keyword)]);
