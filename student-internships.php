<?php

require_once __DIR__ . '/app/student-bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$studentController->checkCsrf()) {
        setFlash('error', 'Invalid request. Please try again.');
    } else {
        $error = $studentController->apply($studentId);

        if ($error === '') {
            setFlash('success', 'Application submitted successfully.');
        } else {
            setFlash('error', $error);
        }
    }

    header("Location: student-internships.php");
    exit;
}

$keyword = $_GET['q'] ?? '';
$type    = $_GET['type'] ?? '';

$internships = $studentController->internships($studentId, $keyword, $type);
$types       = $studentController->internshipTypes();

$pageTitle = 'Internships';
require __DIR__ . '/app/Views/Student/header.php';
require __DIR__ . '/app/Views/Student/internships.php';
require __DIR__ . '/app/Views/Student/footer.php';