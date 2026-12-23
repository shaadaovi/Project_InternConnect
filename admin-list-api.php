
<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

function sendResponse($success, $message, $data = [], $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);

    exit;
}

// Verify administrator session.
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    sendResponse(false, 'Unauthorized access.', [], 401);
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

$database = new Database();
$db = $database->connect();

$adminController = new AdminController($db);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Search administrators.
if ($action === 'search') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        sendResponse(false, 'Invalid request method.', [], 405);
    }

    $keyword = trim($_GET['keyword'] ?? '');

    $admins = $adminController->searchAdmins($keyword);

    sendResponse(true, 'Administrators retrieved.', [
        'admins' => $admins
    ]);
}

// Update administrator account status.
if ($action === 'update_status') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(false, 'Invalid request method.', [], 405);
    }

    if (
    !isset($_SESSION['csrf_token']) ||
    !isset($_POST['csrf_token']) ||
    !is_string($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    sendResponse(false, 'Invalid security token.', [], 403);
}

    $userId = filter_var(
        $_POST['user_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $status = $_POST['status'] ?? '';

    if ($userId === false || $userId <= 0) {
        sendResponse(false, 'Invalid administrator ID.', [], 422);
    }

    if (!in_array($status, ['active', 'suspended'], true)) {
        sendResponse(false, 'Invalid account status.', [], 422);
    }

    $currentAdminUserId = (int) $_SESSION['user_id'];

    if ($userId === $currentAdminUserId) {
        sendResponse(false, 'You cannot change your own account status.', [], 403);
    }

    $updated = $adminController->updateAdminStatus(
        $userId,
        $status,
        $currentAdminUserId
    );

    if (!$updated) {
        sendResponse(false, 'Administrator status could not be updated.', [], 409);
    }

    // Get the actual admin_id using the logged-in user_id.
$adminLookup = $db->prepare(
    "SELECT admin_id FROM admins WHERE user_id = :user_id LIMIT 1"
);

$adminLookup->execute([
    ':user_id' => $currentAdminUserId
]);

$currentAdmin = $adminLookup->fetch(PDO::FETCH_ASSOC);

if ($currentAdmin) {
    $adminController->logActivity(
        $currentAdmin['admin_id'],
        'ADMIN_STATUS_UPDATED',
        'Changed administrator user ID ' . $userId .
        ' status to ' . $status,
        'admin',
        $userId
    );
}

    sendResponse(true, 'Administrator account status updated.');
}

sendResponse(false, 'Invalid action.', [], 400);