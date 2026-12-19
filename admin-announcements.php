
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

// Handle announcement creation.
if (
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' &&
    isset($_POST['create_announcement'])
) {
    // Validate CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    die("Invalid form submission. Please refresh the page and try again.");
}

    $title = trim($_POST['title'] ?? '');
    $announcementMessage = trim($_POST['message'] ?? '');
    $audience = trim($_POST['audience'] ?? '');

    if (
        $title === '' ||
        $announcementMessage === '' ||
        $audience === ''
    ) {

        $message = "All fields are required.";

    } elseif (strlen($title) > 255) {

        $message = "Announcement title is too long.";

    } else {

        // Get the authenticated administrator's database ID.
        $adminId = (int) $_SESSION['user_id'];

        // Retrieve the corresponding admin profile ID.
        $stmt = $db->prepare(
            "SELECT admin_id FROM admins WHERE user_id = :user_id"
        );

        $stmt->execute([':user_id' => $adminId]);

        $adminProfile = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$adminProfile) {

            $message = "Administrator profile not found.";

        } else {

            $created = $adminController->createAnnouncement(
                $adminProfile['admin_id'],
                $title,
                $announcementMessage,
                $audience
            );

            if ($created) {
                $message = "Announcement published successfully.";
            } else {
                $message = "Unable to publish announcement.";
            }
        }
    }
}

// Retrieve all announcements.
$announcements = $adminController->announcements();

// Load Announcement Management View.
require_once __DIR__ . '/app/Views/Admin/announcements.php';

?>
