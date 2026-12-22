<?php

// AJAX endpoint (students only): returns the internship search result as JSON.
// Example: student-search-internships.php?q=web&type=Remote

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/app/student-bootstrap.php';

$keyword = substr(trim($_GET['q'] ?? ''), 0, 100);
$type    = substr(trim($_GET['type'] ?? ''), 0, 100);

// Remember the last search for 30 days (cookie)
$cookieOptions = [
    'expires'  => time() + (30 * 24 * 60 * 60),
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
];
setcookie('student_last_q', $keyword, $cookieOptions);
setcookie('student_last_type', $type, $cookieOptions);

echo json_encode([
    'success' => true,
    'items'   => $studentController->internships($studentId, $keyword, $type)
]);