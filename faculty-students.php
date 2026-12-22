<?php

require_once __DIR__ . '/app/faculty-bootstrap.php';

$studentId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$student = $studentId ? $controller->student($studentId) : false;
$error = '';

if ($student && $_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $error = $controller->addNote($profile['faculty_id'], $studentId);

    if (!$error) {
        header("Location: faculty-notes.php?done=added");
        exit;
    }
}

$applications = $student ? $controller->applications($studentId) : [];
$lastSearch = $_COOKIE['faculty_last_search'] ?? '';

require_once __DIR__ . '/app/Views/Faculty/students.php';
