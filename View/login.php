<?php

session_start();

require_once __DIR__ . '/../config/Database.php';

$database = new Database();
$db = $database->connect();
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$authController = new AuthController($db);
// Generate CSRF token.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$accountTypes = [
    "student" => "Student",
    "company" => "Company or Recruiter",
    "faculty" => "Faculty or Advisor",
    "admin" => "Administrator"
];

$emailPattern = "/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/";
$userIdPattern = "/^[A-Za-z0-9_-]{3,30}$/";

$accountType = "";
$userId = "";
$errors = [];
$formMessage = "";
$formMessageClass = "";

function getPostValue($name)
{
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return $_POST[$name];
    }
    return "";
}

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate CSRF token.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($submittedToken) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    die("Invalid form submission. Please refresh the page and try again.");
}

    $accountType = trim(getPostValue("account-type"));
    $userId = trim(getPostValue("user-id"));
    $password = getPostValue("password");

    if (empty($accountType)) {
        $errors["accountType"] = "Please select your account type";
    } elseif (!in_array($accountType, array_keys($accountTypes), true)) {
        $errors["accountType"] = "Please select a valid account type";
    }

    if (empty($userId)) {
        $errors["userId"] = "User ID or email cannot be empty";
    } elseif (str_contains($userId, "@")) {
        if (!filter_var($userId, FILTER_VALIDATE_EMAIL) || !preg_match($emailPattern, $userId)) {
            $errors["userId"] = "Enter a valid email address";
        }
    } elseif (!preg_match($userIdPattern, $userId)) {
        $errors["userId"] = "Enter a valid email address or a user ID (3 to 30 letters, numbers, hyphens or underscores)";
    }

    if (strlen($password) === 0) {
        $errors["password"] = "Password cannot be empty";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must contain at least 6 characters";
    }

    if (!empty($errors)) {

    $formMessage = "Please correct the errors shown above and try again.";
    $formMessageClass = "form-message-error";

} else {

    $authenticatedUser = $authController->login(
        $userId,
        $password,
        $accountType
    );

    if (!$authenticatedUser) {

        $formMessage = "Invalid login credentials or inactive account.";
        $formMessageClass = "form-message-error";

    } else {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $authenticatedUser['user_id'];
        $_SESSION['email'] = $authenticatedUser['email'];
        $_SESSION['role'] = $authenticatedUser['role'];
        $_SESSION['logged_in'] = true;

       if ($authenticatedUser['role'] === 'admin') {

            header("Location: ../admin-dashboard.php");
            exit;

        } elseif ($authenticatedUser['role'] === 'student') {

            header("Location: ../student-dashboard.php");
            exit;

        } elseif ($authenticatedUser['role'] === 'company') {

            header("Location: ../company-dashboard.php");
            exit;

        } elseif ($authenticatedUser['role'] === 'faculty') {

            header("Location: ../faculty-dashboard.php");
            exit;

        } else {

            $formMessage = "Login successful. Your dashboard integration is pending.";
            $formMessageClass = "form-message-success";

        }
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>InternConnect | Log In</title>

    <link rel="icon" type="image/png" href="../Images/favicon-512.png">

    <link rel="stylesheet" href="../Login_css/login.css">
</head>

<body>

    <header class="site-header">

        <a class="logo" href="homepage.html">
            <img src="../Images/internconnect-logo.png" alt="InternConnect">
        </a>

        <p>University Internship Management System</p>

    </header>

    <main class="login-page">

        <section class="login-introduction">

            <p class="section-label">WELCOME BACK</p>

            <h1>Access Your Internship Dashboard</h1>

            <p>
                Log in to manage your internship activities, applications,
                messages, notifications and professional profile.
            </p>

            <div class="management-features">

                <div class="feature-item">
                    <h3>Manage Applications</h3>
                    <p>View and track your internship application progress.</p>
                </div>

                <div class="feature-item">
                    <h3>Discover Opportunities</h3>
                    <p>Explore internships suited to your skills and goals.</p>
                </div>

                <div class="feature-item">
                    <h3>Stay Connected</h3>
                    <p>Receive updates from companies and university advisors.</p>
                </div>

            </div>

        </section>

        <section class="login-card">

            <h2>Log In to Your Account</h2>

            <p class="login-description">
                Enter your details to continue to your dashboard.
            </p>

           <form id="loginForm" action="login.php" method="post" novalidate>

    <input
        type="hidden"
        name="csrf_token"
        value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
    >

                <div class="form-group">

                    <label for="account-type">Account Type</label>

                    <select id="account-type"
                            name="account-type"
                            class="<?php echo isset($errors["accountType"]) ? "input-error" : ""; ?>">

                        <option value="">Select your account type</option>
                        <?php foreach ($accountTypes as $value => $label) { ?>
                            <option value="<?php echo e($value); ?>"<?php echo $accountType === $value ? " selected" : ""; ?>><?php echo e($label); ?></option>
                        <?php } ?>

                    </select>

                    <p class="error-message" id="accountTypeError"><?php echo e($errors["accountType"] ?? ""); ?></p>

                </div>

                <div class="form-group">

                    <label for="user-id">User ID or Email</label>

                    <input type="text"
                           id="user-id"
                           name="user-id"
                           class="<?php echo isset($errors["userId"]) ? "input-error" : ""; ?>"
                           value="<?php echo e($userId); ?>"
                           placeholder="Enter your user ID or email">

                    <p class="error-message" id="userIdError"><?php echo e($errors["userId"] ?? ""); ?></p>

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           class="<?php echo isset($errors["password"]) ? "input-error" : ""; ?>"
                           placeholder="Enter your password">

                    <p class="error-message" id="passwordError"><?php echo e($errors["password"] ?? ""); ?></p>

                    <label class="show-password">
                        <input type="checkbox" id="show-password">
                        Show password
                    </label>

                </div>

                <div class="form-options">

                    <label class="remember-me">
                        <input type="checkbox" name="remember-me">
                        Remember me
                    </label>

                    <a href="forgot-password.html">
                        Forgot password?
                    </a>

                </div>

                <p class="form-message <?php echo $formMessageClass; ?>" id="loginMessage"><?php echo e($formMessage); ?></p>

                <button class="login-button" type="submit">
                    Log In
                </button>

            </form>

            <p class="signup-text">
                Do not have an account?
                <a href="registration-choice.html">Create an account</a>
            </p>

            <p class="back-home">
                <a href="homepage.html">Return to Homepage</a>
            </p>

        </section>

    </main>

    <footer class="site-footer">

        <p>
            <small>&copy; 2026 InternConnect. All rights reserved.</small>
        </p>

    </footer>

    <script src="../Login_js/login.js"></script>

</body>

</html>