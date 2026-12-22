<?php

session_start();

require_once 'config/Database.php';
require_once 'app/Controllers/AdminController.php';

$database = new Database();
$db = $database->connect();

$adminController = new AdminController($db);
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$verificationMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        http_response_code(403);
        die("Invalid form submission. Please refresh the page and try again.");
    }

    $invitationCode = $_POST['invitation_code'] ?? '';

    if (!is_string($invitationCode)) {
        $invitationCode = '';
    }

    $invitationCode = trim($invitationCode);

    if (empty($invitationCode)) {

        $verificationMessage = "Please enter an invitation code.";

    } else {

        $invitation = $adminController->verifyAdminInvitation($invitationCode);

        if ($invitation) {
            $verificationMessage = "Invitation verified successfully. You may proceed with admin registration.";
        } else {
            $verificationMessage = "Invalid, expired, or already used invitation code.";
        }
    }
}

require_once 'app/Views/Admin/verify-invitation.php';

?>