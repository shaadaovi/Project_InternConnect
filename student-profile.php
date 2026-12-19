<?php

require_once __DIR__ . '/app/student-bootstrap.php';

$profileErrors  = [];
$passwordErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$studentController->checkCsrf()) {
        setFlash('error', 'Invalid request. Please try again.');
        header("Location: student-profile.php");
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $profileErrors = $studentController->updateProfile($userId);

        if (empty($profileErrors)) {
            setFlash('success', 'Profile updated successfully.');
            header("Location: student-profile.php");
            exit;
        }

    } elseif ($action === 'change_password') {
        $passwordErrors = $studentController->changePassword($userId);

        if (empty($passwordErrors)) {
            setFlash('success', 'Password changed successfully.');
            header("Location: student-profile.php");
            exit;
        }

    } elseif ($action === 'delete_account') {

        if ($studentController->deleteAccount($userId)) {
            session_destroy();
            session_start();
            setFlash('success', 'Your account has been deleted.');
            header("Location: View/login.php");
            exit;
        }

        setFlash('error', 'Wrong password. Your account was not deleted.');
        header("Location: student-profile.php");
        exit;
    }
}

$profile = $studentController->profile($userId);

// Show submitted values again if the form had errors
$old = $profileErrors ? $_POST : [
    'first-name'      => $profile['first_name'],
    'last-name'       => $profile['last_name'],
    'personal-email'  => $profile['personal_email'],
    'program'         => $profile['program'],
    'study-year'      => $profile['study_year'],
    'graduation-year' => $profile['graduation_year'],
    'contact-number'  => $profile['contact_number'],
    'current-address' => $profile['current_address'],
    'city'            => $profile['city'],
    'country'         => $profile['country'],
    'skills'          => $profile['skills']
];

$programs = ['bba','cse','eee','coe','ipe','architecture','pharmacy','data-science','cyber-security','english','law','economics','journalism'];
$years = ['first-year','second-year','third-year','fourth-year'];
$gradYears = ['2026','2027','2028','2029','2030'];

$pageTitle = 'My Profile';
require __DIR__ . '/app/Views/Student/header.php';
require __DIR__ . '/app/Views/Student/profile.php';
require __DIR__ . '/app/Views/Student/footer.php';