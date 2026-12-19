<?php

require_once 'config/Database.php';
require_once 'app/Controllers/AdminController.php';

$database = new Database();
$db = $database->connect();

$adminController = new AdminController($db);

$verificationMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST')  {

    $invitationCode = trim($_POST['invitation_code'] ?? '');

    if (empty($invitationCode)) {

        $verificationMessage = "Please enter an invitation code.";

    } else {

        $invitation = $adminController->verifyAdminInvitation(
            $invitationCode
        );

        if ($invitation) {
            $verificationMessage = "Invitation verified successfully. You may proceed with admin registration.";
        } else {
            $verificationMessage = "Invalid, expired, or already used invitation code.";
        }
    }
}

require_once 'app/Views/Admin/verify-invitation.php';

?>