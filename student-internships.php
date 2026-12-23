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

$cookieOptions = [
    'expires'  => time() + (30 * 24 * 60 * 60),   // 30 days
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
];

// "Clear saved search" link: delete the two cookies
if (isset($_GET['clear'])) {
    setcookie('student_last_q', '', time() - 3600, '/');
    setcookie('student_last_type', '', time() - 3600, '/');
    header("Location: student-internships.php");
    exit;
}

if (isset($_GET['q']) || isset($_GET['type'])) {
    // The student searched: remember it in cookies
    $keyword = substr(trim($_GET['q'] ?? ''), 0, 100);
    $type    = substr(trim($_GET['type'] ?? ''), 0, 100);

    setcookie('student_last_q', $keyword, $cookieOptions);
    setcookie('student_last_type', $type, $cookieOptions);
} else {
    // First visit of this page: reuse the last search from the cookies
    $keyword = $_COOKIE['student_last_q'] ?? '';
    $type    = $_COOKIE['student_last_type'] ?? '';
}

$usedSavedSearch = !isset($_GET['q']) && !isset($_GET['type']) && ($keyword !== '' || $type !== '');

$internships = $studentController->internships($studentId, $keyword, $type);
$types       = $studentController->internshipTypes();

$pageTitle = 'Internships';
require __DIR__ . '/app/Views/Student/header.php';
require __DIR__ . '/app/Views/Student/internships.php';
require __DIR__ . '/app/Views/Student/footer.php';