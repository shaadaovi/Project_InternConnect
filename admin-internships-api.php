<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

function sendInternshipJson($success, $message, $data = [], $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode(
        [
            'success' => $success,
            'message' => $message,
            'data' => $data
        ],
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

// Verify administrator authentication.
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    sendInternshipJson(false, 'Administrator authentication required.', [], 401);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    sendInternshipJson(false, 'Method not allowed.', [], 405);
}

// Validate CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    !isset($_SESSION['csrf_token']) ||
    !is_string($submittedToken) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    sendInternshipJson(false, 'Invalid security token. Refresh the page.', [], 403);
}

// Validate internship ID.
$internshipId = filter_var(
    $_POST['internship_id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($internshipId === false || $internshipId === null || $internshipId < 1) {
    sendInternshipJson(false, 'Invalid internship ID.', [], 400);
}

// Validate status.
$status = trim($_POST['status'] ?? '');

$allowedStatuses = ['approved', 'rejected'];

if (!in_array($status, $allowedStatuses, true)) {
    sendInternshipJson(false, 'Invalid internship status.', [], 400);
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

try {

    $database = new Database();
    $db = $database->connect();

    $adminController = new AdminController($db);

    // Only pending internships can be updated.
    $updated = $adminController->updateInternshipStatus(
        $internshipId,
        $status
    );

    if (!$updated) {
        sendInternshipJson(
            false,
            'Unable to update. This internship may already have been reviewed or may not exist.',
            [],
            409
        );
    }

    // Record administrator activity.
    $adminController->logActivity(
        (int)$_SESSION['user_id'],
        'INTERNSHIP_STATUS_UPDATED',
        "Administrator changed internship ID {$internshipId} status to {$status}.",
        'internship',
        $internshipId
    );

    sendInternshipJson(
        true,
        'Internship ' . $status . ' successfully.',
        [
            'internship_id' => $internshipId,
            'status' => $status
        ]
    );

} catch (Throwable $exception) {

    error_log('Admin Internship API Error: ' . $exception->getMessage());

    sendInternshipJson(
        false,
        'A server error occurred. Please try again.',
        [],
        500
    );
}

?>