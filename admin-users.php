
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

// Generate CSRF token if it does not exist.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Connect to database.
$database = new Database();
$db = $database->connect();

// Initialize Admin Controller.
$adminController = new AdminController($db);

$message = '';

// Handle account status update.
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_status'])
) {
    // Validate CSRF token.
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        die("Invalid form submission. Please refresh the page and try again.");
    }

    $userId = filter_var(
        $_POST['user_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $status = trim($_POST['status'] ?? '');

    $allowedStatuses = ['active', 'suspended', 'pending'];

    if ($userId === false || $userId === null || $userId < 1) {

        $message = "Invalid user ID.";

    } elseif (!in_array($status, $allowedStatuses, true)) {

        $message = "Invalid account status.";

    } else {

        $updated = $adminController->updateUserStatus(
            $userId,
            $status
        );

        if ($updated) {

            $message = "User account status updated successfully.";

            // Record administrator activity.
            $adminId = filter_var(
                $_SESSION['user_id'],
                FILTER_VALIDATE_INT
            );

            if ($adminId !== false && $adminId !== null && $adminId > 0) {
                $adminController->logActivity(
                    $adminId,
                    'USER_STATUS_UPDATED',
                    "Administrator updated user ID {$userId} status to {$status}.",
                    'user',
                    $userId
                );
            }

        } else {

            $message = "Unable to update user account status.";

        }
    }
}

// Handle search request.
$keyword = trim($_GET['search'] ?? '');

if ($keyword !== '') {
    $users = $adminController->search($keyword);
} else {
    $users = $adminController->users();
}

// Load User Management View.
require_once __DIR__ . '/app/Views/Admin/users.php';

?>
