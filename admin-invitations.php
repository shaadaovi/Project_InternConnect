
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
$generatedCode = '';

// Retrieve authenticated administrator profile ID.
$stmt = $db->prepare(
    "SELECT admin_id FROM admins WHERE user_id = :user_id"
);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$adminProfile = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$adminProfile) {
    die("Administrator profile not found.");
}

$createdBy = (int) $adminProfile['admin_id'];

// Handle invitation creation.
if (
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' &&
    isset($_POST['create_invitation'])
) {
    // Validate CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    die("Invalid form submission. Please refresh the page and try again.");
}

    $adminRole = trim($_POST['admin_role'] ?? '');

    $expirationDays = filter_var(
        $_POST['expiration_days'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (
        $expirationDays === false ||
        $expirationDays < 1 ||
        $expirationDays > 30
    ) {

        $message = "Invalid expiration period.";

    } else {

        // Generate secure invitation code.
        $generatedCode = bin2hex(random_bytes(16));

        // Hash invitation code before storing it.
        $codeHash = hash('sha256', $generatedCode);

        // Calculate expiration date.
        $expiresAt = date(
            'Y-m-d H:i:s',
            strtotime("+{$expirationDays} days")
        );

        $created = $adminController->createAdminInvitation(
            $codeHash,
            $adminRole,
            $createdBy,
            $expiresAt
        );

        if ($created) {
            $message = "Invitation generated successfully.";
        } else {
            $message = "Unable to generate invitation.";
            $generatedCode = '';
        }
    }
}

// Retrieve all invitations.
$invitations = $adminController->adminInvitations();

// Load view.
require_once __DIR__ . '/app/Views/Admin/invitations.php';

?>
