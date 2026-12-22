<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

function sendInvitationJson($success, $message, $data = [], $httpCode = 200)
{
    http_response_code($httpCode);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);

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
    sendInvitationJson(false, 'Unauthorized access.', [], 401);
}

// Only POST requests are allowed.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendInvitationJson(false, 'Invalid request method.', [], 405);
}

// Validate CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($submittedToken) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    sendInvitationJson(false, 'Invalid security token. Refresh the page and try again.', [], 403);
}

// Read input.
$adminRole = trim($_POST['admin_role'] ?? '');

$expirationDays = filter_var(
    $_POST['expiration_days'] ?? '',
    FILTER_VALIDATE_INT
);

$allowedRoles = [
    'verification-officer',
    'internship-moderator',
    'support-officer',
    'content-manager',
    'finance-officer'
];

// Validate administrator role.
if (!in_array($adminRole, $allowedRoles, true)) {
    sendInvitationJson(false, 'Invalid administrator role.', [], 422);
}

// Validate expiration.
if (
    $expirationDays === false ||
    $expirationDays < 1 ||
    $expirationDays > 30
) {
    sendInvitationJson(false, 'Expiration must be between 1 and 30 days.', [], 422);
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

try {

    $database = new Database();
    $db = $database->connect();

    $adminController = new AdminController($db);

    // Retrieve administrator profile ID.
    $stmt = $db->prepare(
        "SELECT admin_id FROM admins WHERE user_id = :user_id"
    );

    $stmt->execute([
        ':user_id' => (int) $_SESSION['user_id']
    ]);

    $adminProfile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$adminProfile) {
        sendInvitationJson(false, 'Administrator profile not found.', [], 404);
    }

    $createdBy = (int) $adminProfile['admin_id'];

    // Generate a secure invitation code.
    $generatedCode = bin2hex(random_bytes(16));

    // Store only the SHA-256 hash.
    $codeHash = hash('sha256', $generatedCode);

    // Calculate expiration date.
    $expiresAt = date(
        'Y-m-d H:i:s',
        strtotime("+{$expirationDays} days")
    );

    // Create invitation.
    $created = $adminController->createAdminInvitation(
        $codeHash,
        $adminRole,
        $createdBy,
        $expiresAt
    );

    if (!$created) {
        sendInvitationJson(false, 'Unable to generate invitation.', [], 500);
    }

    // Log administrator activity.
    $adminController->logActivity(
        (int) $_SESSION['user_id'],
        'ADMIN_INVITATION_CREATED',
        'Generated an administrator invitation for role: ' . $adminRole,
        'admin_invitation',
        null
    );

    // Retrieve updated invitation list.
    $invitations = $adminController->adminInvitations();

    sendInvitationJson(
        true,
        'Invitation generated successfully.',
        [
            'invitation_code' => $generatedCode,
            'invitations' => $invitations
        ]
    );

} catch (Throwable $e) {

    error_log('Admin invitation API error: ' . $e->getMessage());

    sendInvitationJson(
        false,
        'A server error occurred while generating the invitation.',
        [],
        500
    );
}

?>