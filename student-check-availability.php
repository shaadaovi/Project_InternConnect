<?php

// AJAX endpoint (public): checks if a username, email or student ID is free.
// Example: student-check-availability.php?field=username&value=erin_01

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/StudentController.php';

$field = $_GET['field'] ?? '';
$value = $_GET['value'] ?? '';

if (!in_array($field, ['username', 'email', 'student-id'], true)) {
    http_response_code(400);
    echo json_encode(['available' => false, 'message' => 'Invalid field.']);
    exit;
}

$database = new Database();
$controller = new StudentController($database->connect());

echo json_encode($controller->checkAvailability($field, $value));