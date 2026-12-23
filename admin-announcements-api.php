
<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

function sendAnnouncementJson($success, $message, $data = [], $httpCode = 200)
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
    sendAnnouncementJson(false, 'Unauthorized access.', [], 401);
}

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendAnnouncementJson(false, 'Invalid request method.', [], 405);
}

// Validate CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($submittedToken) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    sendAnnouncementJson(false, 'Invalid security token. Refresh the page and try again.', [], 403);
}

// Read action.
$action = $_POST['action'] ?? 'create';

if (!is_string($action) || !in_array($action, ['create', 'update', 'archive'], true)) {
    sendAnnouncementJson(false, 'Invalid announcement action.', [], 422);
}

// Read announcement ID.
$announcementId = filter_var(
    $_POST['announcement_id'] ?? null,
    FILTER_VALIDATE_INT
);

// Read and validate announcement fields for create/update.
$title = trim((string) ($_POST['title'] ?? ''));
$announcementMessage = trim((string) ($_POST['message'] ?? ''));
$audience = trim((string) ($_POST['audience'] ?? ''));

$allowedAudiences = ['all', 'students', 'companies', 'faculty'];

if ($action === 'create' || $action === 'update') {

    if ($title === '' || $announcementMessage === '' || $audience === '') {
        sendAnnouncementJson(false, 'All fields are required.', [], 422);
    }

    if (strlen($title) > 200) {
        sendAnnouncementJson(false, 'Announcement title cannot exceed 200 characters.', [], 422);
    }

    if (!in_array($audience, $allowedAudiences, true)) {
        sendAnnouncementJson(false, 'Invalid target audience.', [], 422);
    }
}

if (($action === 'update' || $action === 'archive') &&
    ($announcementId === false || $announcementId <= 0)
) {
    sendAnnouncementJson(false, 'Invalid announcement ID.', [], 422);
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

try {

    $database = new Database();
    $db = $database->connect();

    $adminController = new AdminController($db);

    $userId = (int) $_SESSION['user_id'];

    // Perform requested action.
    if ($action === 'create') {

        // Find administrator profile.
        $stmt = $db->prepare(
            "SELECT admin_id FROM admins WHERE user_id = :user_id"
        );

        $stmt->execute([
            ':user_id' => $userId
        ]);

        $adminProfile = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$adminProfile) {
            sendAnnouncementJson(false, 'Administrator profile not found.', [], 404);
        }

        $created = $adminController->createAnnouncement(
            (int) $adminProfile['admin_id'],
            $title,
            $announcementMessage,
            $audience
        );

        if (!$created) {
            sendAnnouncementJson(false, 'Unable to publish announcement.', [], 500);
        }

        $adminController->logActivity(
            $userId,
            'ANNOUNCEMENT_CREATED',
            'Published announcement: ' . $title,
            'announcement',
            null
        );

        $successMessage = 'Announcement published successfully.';

    } elseif ($action === 'update') {

        $updated = $adminController->updateAnnouncement(
            $announcementId,
            $title,
            $announcementMessage,
            $audience
        );

        if (!$updated) {
            sendAnnouncementJson(false, 'Unable to update announcement.', [], 404);
        }

        $adminController->logActivity(
            $userId,
            'ANNOUNCEMENT_UPDATED',
            'Updated announcement: ' . $title,
            'announcement',
            $announcementId
        );

        $successMessage = 'Announcement updated successfully.';

    } elseif ($action === 'archive') {

        $archived = $adminController->archiveAnnouncement(
            $announcementId
        );

        if (!$archived) {
            sendAnnouncementJson(false, 'Announcement not found or already archived.', [], 404);
        }

        $adminController->logActivity(
            $userId,
            'ANNOUNCEMENT_ARCHIVED',
            'Archived announcement ID: ' . $announcementId,
            'announcement',
            $announcementId
        );

        $successMessage = 'Announcement archived successfully.';
    }

    // Return refreshed announcement list.
    $announcements = $adminController->announcements();

    sendAnnouncementJson(
        true,
        $successMessage,
        [
            'announcements' => $announcements
        ]
    );

} catch (Throwable $e) {

    error_log('Announcement API error: ' . $e->getMessage());

    sendAnnouncementJson(
        false,
        'A server error occurred while managing the announcement.',
        [],
        500
    );
}

?>
