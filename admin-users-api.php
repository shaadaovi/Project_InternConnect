<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

function sendJsonResponse($success, $message, $data = [], $statusCode = 200)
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

// Check administrator authentication.
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    sendJsonResponse(false, 'Administrator authentication required.', [], 401);
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

try {
    $database = new Database();
    $db = $database->connect();

    $adminController = new AdminController($db);

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    // AJAX user search.
    if ($method === 'GET' && $action === 'search') {

        $keyword = trim($_GET['keyword'] ?? '');

        if (strlen($keyword) > 100) {
            sendJsonResponse(false, 'Search keyword is too long.', [], 400);
        }

        $users = $keyword !== ''
            ? $adminController->search($keyword)
            : $adminController->users();

        sendJsonResponse(
            true,
            'Users retrieved successfully.',
            ['users' => $users]
        );
    }

    // AJAX account status update.
    if ($method === 'POST' && $action === 'update_status') {

        // Validate CSRF token.
        $submittedToken = $_POST['csrf_token'] ?? '';

        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($submittedToken) ||
            !hash_equals($_SESSION['csrf_token'], $submittedToken)
        ) {
            sendJsonResponse(false, 'Invalid security token. Refresh the page.', [], 403);
        }

        // Validate user ID.
        $userId = filter_var(
            $_POST['user_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($userId === false || $userId === null || $userId < 1) {
            sendJsonResponse(false, 'Invalid user ID.', [], 400);
        }

        // Prevent an administrator from changing their own account status.
        if ((int)$userId === (int)$_SESSION['user_id']) {
            sendJsonResponse(
                false,
                'You cannot change your own account status.',
                [],
                403
            );
        }

        // Validate requested status.
        $status = trim($_POST['status'] ?? '');

        $allowedStatuses = ['active', 'suspended', 'pending'];

        if (!in_array($status, $allowedStatuses, true)) {
            sendJsonResponse(false, 'Invalid account status.', [], 400);
        }

        // Update account status.
        $updated = $adminController->updateUserStatus($userId, $status);

        if (!$updated) {
            sendJsonResponse(
                false,
                'Unable to update the account status.',
                [],
                500
            );
        }

        // Record administrator activity.
        $adminController->logActivity(
            (int)$_SESSION['user_id'],
            'USER_STATUS_UPDATED',
            "Administrator updated user ID {$userId} status to {$status}.",
            'user',
            $userId
        );

        sendJsonResponse(
            true,
            'Account status updated successfully.',
            [
                'user_id' => $userId,
                'account_status' => $status
            ]
        );
    }

    sendJsonResponse(false, 'Invalid API request.', [], 400);

} catch (Throwable $exception) {

    error_log('Admin Users API Error: ' . $exception->getMessage());

    sendJsonResponse(
        false,
        'A server error occurred. Please try again.',
        [],
        500
    );
}

?>