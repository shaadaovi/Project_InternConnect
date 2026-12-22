<?php

require_once __DIR__ . '/app/student-bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$studentController->checkCsrf()) {
        setFlash('error', 'Invalid request. Please try again.');
    } elseif ($studentController->withdraw($studentId)) {
        setFlash('success', 'Application withdrawn.');
    } else {
        setFlash('error', 'Only applications that are still "submitted" can be withdrawn.');
    }

    header("Location: student-applications.php");
    exit;
}

$applications = $studentController->applications($studentId);

$pageTitle = 'My Applications';
require __DIR__ . '/app/Views/Student/header.php';
require __DIR__ . '/app/Views/Student/applications.php';
require __DIR__ . '/app/Views/Student/footer.php';