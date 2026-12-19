<?php

session_start();

// Check administrator authentication.
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: View/login.php");
    exit;
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

// Connect to database.
$database = new Database();
$db = $database->connect();

// Initialize Admin Controller.
$adminController = new AdminController($db);

$message = '';

// Handle internship status update.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Validate CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    die("Invalid form submission. Please refresh the page and try again.");
}

    $internshipId = filter_var(
        $_POST['internship_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $status = trim($_POST['status'] ?? '');

    if (
        $internshipId === false ||
        $internshipId === null ||
        $internshipId < 1
    ) {

        $message = "Invalid internship ID.";

    } else {

        $updated = $adminController->updateInternshipStatus(
            $internshipId,
            $status
        );

        if ($updated) {
            $message = "Internship status updated successfully.";
        } else {
            $message = "Unable to update internship status.";
        }
    }
}

// Retrieve all internships.
$internships = $adminController->internships();

// Load Internship Management View.
require_once __DIR__ . '/app/Views/Admin/internships.php';

?>
