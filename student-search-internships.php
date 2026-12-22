<?php

// AJAX endpoint (students only): returns the internship search result as JSON.
// Example: student-search-internships.php?q=web&type=Remote

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/app/student-bootstrap.php';

$keyword = $_GET['q'] ?? '';
$type    = $_GET['type'] ?? '';

echo json_encode([
    'success' => true,
    'items'   => $studentController->internships($studentId, $keyword, $type)
]);