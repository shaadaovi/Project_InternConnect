<?php

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';

$database = new Database();
$db = $database->connect();

$adminController = new AdminController($db);
// Generate CSRF token.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$verifiedInvitation = false;
$invitationDetails = null;

$adminRoles = [
    "verification-officer" => "Verification Officer",
    "internship-moderator" => "Internship Moderator",
    "support-officer" => "Support Officer",
    "content-manager" => "Content Manager",
    "finance-officer" => "Reports and Finance Officer"
];

$namePattern = "/^[A-Za-z]+( [A-Za-z]+)*$/";
$emailPattern = "/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/";
$phonePattern = "/^01[3-9][0-9]{8}$/";
$securityCodePattern = "/^[a-fA-F0-9]{32}$/";
$staffIdPattern = "/^[A-Za-z][A-Za-z0-9_]{3,19}$/";
$strongPasswordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/";

$fields = [
    "security-code", "admin-role", "full-name", "staff-id", "date-of-birth",
    "phone", "email", "street-address", "city", "postal-code", "region",
    "country", "emergency-name", "emergency-relationship", "emergency-phone"
];

$values = [];
foreach ($fields as $field) {
    $values[$field] = "";
}

$errors = [];
$agreeTerms = false;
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

function fieldError($errors, $key)
{
    return isset($errors[$key]) ? $errors[$key] : "";
}

function errorClass($errors, $key)
{
    return isset($errors[$key]) ? "input-error" : "";
}

function checkLetters($text, $pattern, $emptyMessage, $invalidMessage)
{
    if (empty($text)) {
        return $emptyMessage;
    }
    if (!preg_match($pattern, $text)) {
        return $invalidMessage;
    }
    return "";
}

function checkPhone($phone, $pattern, $emptyMessage)
{
    if (empty($phone)) {
        return $emptyMessage;
    }
    if (!ctype_digit($phone)) {
        return "Phone number should contain only digits";
    }
    if (!preg_match($pattern, $phone)) {
        return "Enter a valid 11-digit phone number, for example 01XXXXXXXXX";
    }
    return "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validate CSRF token.
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        http_response_code(403);
        die("Invalid form submission. Please refresh the page and try again.");
    }

    foreach ($fields as $field) {
        $values[$field] = trim(getPostValue($field));
    }
    $password = getPostValue("password");
    $confirmPassword = getPostValue("confirm-password");
    $agreeTerms = isset($_POST["agree-terms"]);

   $securityCode = $values["security-code"];

if (empty($securityCode)) {

    $errors["security-code"] = "Security code is required";

} elseif (!preg_match($securityCodePattern, $securityCode)) {

    $errors["security-code"] = "Enter a valid 32-character invitation code";

} else {

    $invitationDetails = $adminController->verifyAdminInvitation(
        $securityCode
    );

    if (!$invitationDetails) {

        $errors["security-code"] = "Invalid, expired, or already used invitation code";

    } else {

        $verifiedInvitation = true;

        // Assign the role specified in the invitation.
        $values["admin-role"] = $invitationDetails["admin_role"];
    }
}

    if (!$verifiedInvitation) {

    $errors["admin-role"] = "A valid invitation is required to assign an administrator role";

} elseif (!in_array(
    $values["admin-role"],
    array_keys($adminRoles),
    true
)) {

    $errors["admin-role"] = "Invalid administrator role assigned by invitation";

}

    $letterFields = [
        "full-name" => ["Name cannot be empty", "Name should contain only letters"],
        "city" => ["City is required", "City should contain only letters"],
        "country" => ["Country is required", "Country should contain only letters"],
        "emergency-name" => ["Contact name cannot be empty", "Contact name should contain only letters"],
        "emergency-relationship" => ["Relationship is required", "Relationship should contain only letters"]
    ];

    foreach ($letterFields as $key => $messages) {
        $message = checkLetters($values[$key], $namePattern, $messages[0], $messages[1]);
        if ($message !== "") {
            $errors[$key] = $message;
        }
    }

    $staffId = $values["staff-id"];
    if (empty($staffId)) {
        $errors["staff-id"] = "Staff ID is required";
    } elseif (strlen($staffId) < 4 || strlen($staffId) > 20) {
        $errors["staff-id"] = "Staff ID must be 4 to 20 characters long";
    } elseif (!preg_match($staffIdPattern, $staffId)) {
        $errors["staff-id"] = "Staff ID must start with a letter and contain only letters, numbers or underscores";
    }

    $dateOfBirth = $values["date-of-birth"];
    if (empty($dateOfBirth)) {
        $errors["date-of-birth"] = "Date of birth is required";
    } else {
        $parts = explode("-", $dateOfBirth);

        if (count($parts) !== 3
            || !ctype_digit($parts[0]) || !ctype_digit($parts[1]) || !ctype_digit($parts[2])
            || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
            $errors["date-of-birth"] = "Enter a valid date of birth";
        } else {
            $birthDate = new DateTime($dateOfBirth);
            $today = new DateTime("today");

            if ($birthDate > $today) {
                $errors["date-of-birth"] = "Date of birth cannot be in the future";
            } elseif ($birthDate->diff($today)->y < 18) {
                $errors["date-of-birth"] = "You must be at least 18 years old to register as an administrator";
            }
        }
    }

    $message = checkPhone($values["phone"], $phonePattern, "Phone number cannot be empty");
    if ($message !== "") {
        $errors["phone"] = $message;
    }

    $email = $values["email"];
    if (empty($email)) {
        $errors["email"] = "Email cannot be empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match($emailPattern, $email)) {
        $errors["email"] = "Enter a valid email address";
    }

    $street = $values["street-address"];
    if (empty($street)) {
        $errors["street-address"] = "Street address is required";
    } elseif (strlen($street) < 10) {
        $errors["street-address"] = "Street address must be at least 10 characters";
    }

    $postalCode = $values["postal-code"];
    if (empty($postalCode)) {
        $errors["postal-code"] = "Postal code is required";
    } elseif (!ctype_digit($postalCode) || strlen($postalCode) < 4 || strlen($postalCode) > 6) {
        $errors["postal-code"] = "Postal code must be 4 to 6 digits";
    }

    if (!empty($values["region"]) && !preg_match($namePattern, $values["region"])) {
        $errors["region"] = "State or region should contain only letters";
    }

    $message = checkPhone($values["emergency-phone"], $phonePattern, "Contact phone number cannot be empty");
    if ($message !== "") {
        $errors["emergency-phone"] = $message;
    } elseif (strcmp($values["emergency-phone"], $values["phone"]) === 0) {
        $errors["emergency-phone"] = "Emergency contact number must be different from your own number";
    }

    if (strlen($password) === 0) {
        $errors["password"] = "Password cannot be empty";
    } elseif (!preg_match($strongPasswordPattern, $password)) {
        $errors["password"] = "Password is too weak. Use at least 8 characters with an uppercase letter, a lowercase letter, a number and a special character";
    } elseif ($staffId !== "" && str_contains(strtolower($password), strtolower($staffId))) {
        $errors["password"] = "Password must not contain your staff ID";
    }

    if (strlen($confirmPassword) === 0) {
        $errors["confirm-password"] = "Please confirm your password";
    } elseif (strcmp($password, $confirmPassword) !== 0) {
        $errors["confirm-password"] = "Passwords do not match";
    }

    if (!$agreeTerms) {
        $errors["agree-terms"] = "You must agree before registering";
    }

   if (!empty($errors)) {

    $formMessage = "Please correct the errors shown above and try again.";
    $formMessageClass = "form-message-error";

} else {

    $registrationData = [
        'invitation_code' => $securityCode,
        'admin_role' => $invitationDetails['admin_role'],
        'full_name' => $values['full-name'],
        'staff_id' => $values['staff-id'],
        'date_of_birth' => $values['date-of-birth'],
        'phone' => $values['phone'],
        'email' => $values['email'],
        'address' => $values['street-address'],
        'city' => $values['city'],
        'postal_code' => $values['postal-code'],
        'region' => $values['region'],
        'country' => $values['country'],
        'emergency_name' => $values['emergency-name'],
        'emergency_relationship' => $values['emergency-relationship'],
        'emergency_phone' => $values['emergency-phone'],
        'password' => $password
    ];

    if ($adminController->registerAdmin($registrationData)) {

        $formMessage = "Administrator registration successful! You can now log in.";
        $formMessageClass = "form-message-success";

    } else {

        $formMessage = "Registration failed. The email or staff ID may already exist, or the invitation may no longer be valid.";
        $formMessageClass = "form-message-error";

    }
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>InternConnect | Administrator Registration</title>

    <link rel="icon" type="image/png" href="../Images/favicon-512.png">

    <link rel="stylesheet" href="../Admin_css/create-admin.css">
</head>

<body>

    <header class="site-header">

        <a class="logo" href="../View/homepage.html">
            <img src="../Images/internconnect-logo.png" alt="InternConnect">
        </a>

        <p>Platform Administration</p>

    </header>

    <main class="form-page">

        <section class="intro-section">

            <p class="section-label">INVITATION ONLY</p>

            <h1>Administrator Registration</h1>

            <p>
                Administrator accounts are created by invitation only.
                Enter the security code from your invitation email and
                complete your details to register.
            </p>

        </section>

        <section class="form-card">

            <form id="adminRegistrationForm" action="create-admin.php" method="post" novalidate>
                <input
    type="hidden"
    name="csrf_token"
    value="<?php echo e($_SESSION['csrf_token']); ?>"
>

                <h2 class="form-section-title">Invitation and Role</h2>

                <div class="form-row">

                    <div class="form-group">
                        <label for="security-code">Security code</label>
                        <input type="text" id="security-code" name="security-code"
                               class="<?php echo errorClass($errors, "security-code"); ?>"
                               value="<?php echo e($values["security-code"]); ?>"
                               placeholder="Code from your invitation email"
                               autocomplete="off">
                        <p class="error-message" id="securityCodeError"><?php echo e(fieldError($errors, "security-code")); ?></p>
                    </div>

                    <div class="form-group">
    <label for="admin-role">Assigned administrator role</label>

    <?php if (
        $verifiedInvitation &&
        isset($adminRoles[$values["admin-role"]])
    ): ?>

        <input
            type="text"
            value="<?php echo e($adminRoles[$values["admin-role"]]); ?>"
            readonly
        >

        <input
            type="hidden"
            id="admin-role"
            name="admin-role"
            value="<?php echo e($values["admin-role"]); ?>"
        >

    <?php else: ?>

        <input
            type="text"
            value="Enter a valid invitation code first"
            readonly
        >

    <?php endif; ?>

    <p class="error-message" id="adminRoleError">
        <?php echo e(fieldError($errors, "admin-role")); ?>
    </p>
</div>

                </div>

                <h2 class="form-section-title">Personal Information</h2>

                <div class="form-row">

                    <div class="form-group">
                        <label for="full-name">Full name</label>
                        <input type="text" id="full-name" name="full-name"
                               class="<?php echo errorClass($errors, "full-name"); ?>"
                               value="<?php echo e($values["full-name"]); ?>"
                               placeholder="Enter your full name">
                        <p class="error-message" id="fullNameError"><?php echo e(fieldError($errors, "full-name")); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="staff-id">Staff ID (username)</label>
                        <input type="text" id="staff-id" name="staff-id"
                               class="<?php echo errorClass($errors, "staff-id"); ?>"
                               value="<?php echo e($values["staff-id"]); ?>"
                               placeholder="Choose your staff ID">
                        <p class="error-message" id="staffIdError"><?php echo e(fieldError($errors, "staff-id")); ?></p>
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="date-of-birth">Date of birth</label>
                        <input type="date" id="date-of-birth" name="date-of-birth"
                               class="<?php echo errorClass($errors, "date-of-birth"); ?>"
                               value="<?php echo e($values["date-of-birth"]); ?>">
                        <p class="error-message" id="dateOfBirthError"><?php echo e(fieldError($errors, "date-of-birth")); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone number</label>
                        <input type="tel" id="phone" name="phone"
                               class="<?php echo errorClass($errors, "phone"); ?>"
                               value="<?php echo e($values["phone"]); ?>"
                               placeholder="01XXXXXXXXX">
                        <p class="error-message" id="phoneError"><?php echo e(fieldError($errors, "phone")); ?></p>
                    </div>

                </div>

                <div class="form-group">
                    <label for="email">Personal email</label>
                    <input type="email" id="email" name="email"
                           class="<?php echo errorClass($errors, "email"); ?>"
                           value="<?php echo e($values["email"]); ?>"
                           placeholder="name@example.com">
                    <p class="error-message" id="emailError"><?php echo e(fieldError($errors, "email")); ?></p>
                </div>

                <h2 class="form-section-title">Current Address</h2>

                <div class="form-group">
                    <label for="street-address">Street address</label>
                    <input type="text" id="street-address" name="street-address"
                           class="<?php echo errorClass($errors, "street-address"); ?>"
                           value="<?php echo e($values["street-address"]); ?>"
                           placeholder="House, road and area">
                    <p class="error-message" id="streetAddressError"><?php echo e(fieldError($errors, "street-address")); ?></p>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city"
                               class="<?php echo errorClass($errors, "city"); ?>"
                               value="<?php echo e($values["city"]); ?>"
                               placeholder="Enter your city">
                        <p class="error-message" id="cityError"><?php echo e(fieldError($errors, "city")); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="postal-code">Postal code</label>
                        <input type="text" id="postal-code" name="postal-code"
                               class="<?php echo errorClass($errors, "postal-code"); ?>"
                               value="<?php echo e($values["postal-code"]); ?>"
                               placeholder="Enter postal code">
                        <p class="error-message" id="postalCodeError"><?php echo e(fieldError($errors, "postal-code")); ?></p>
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="region">State or region (optional)</label>
                        <input type="text" id="region" name="region"
                               class="<?php echo errorClass($errors, "region"); ?>"
                               value="<?php echo e($values["region"]); ?>"
                               placeholder="Enter state or region">
                        <p class="error-message" id="regionError"><?php echo e(fieldError($errors, "region")); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="country">Country</label>
                        <input type="text" id="country" name="country"
                               class="<?php echo errorClass($errors, "country"); ?>"
                               value="<?php echo e($values["country"]); ?>"
                               placeholder="Enter your country">
                        <p class="error-message" id="countryError"><?php echo e(fieldError($errors, "country")); ?></p>
                    </div>

                </div>

                <h2 class="form-section-title">Emergency Contact</h2>

                <div class="form-row">

                    <div class="form-group">
                        <label for="emergency-name">Contact name</label>
                        <input type="text" id="emergency-name" name="emergency-name"
                               class="<?php echo errorClass($errors, "emergency-name"); ?>"
                               value="<?php echo e($values["emergency-name"]); ?>"
                               placeholder="Enter contact name">
                        <p class="error-message" id="emergencyNameError"><?php echo e(fieldError($errors, "emergency-name")); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="emergency-relationship">Relationship</label>
                        <input type="text" id="emergency-relationship"
                               name="emergency-relationship"
                               class="<?php echo errorClass($errors, "emergency-relationship"); ?>"
                               value="<?php echo e($values["emergency-relationship"]); ?>"
                               placeholder="For example, parent or spouse">
                        <p class="error-message" id="emergencyRelationshipError"><?php echo e(fieldError($errors, "emergency-relationship")); ?></p>
                    </div>

                </div>

                <div class="form-group">
                    <label for="emergency-phone">Contact phone number</label>
                    <input type="tel" id="emergency-phone" name="emergency-phone"
                           class="<?php echo errorClass($errors, "emergency-phone"); ?>"
                           value="<?php echo e($values["emergency-phone"]); ?>"
                           placeholder="01XXXXXXXXX">
                    <p class="error-message" id="emergencyPhoneError"><?php echo e(fieldError($errors, "emergency-phone")); ?></p>
                </div>

                <h2 class="form-section-title">Account Security</h2>

                <div class="form-row">

                    <div class="form-group">
                        <label for="password">Create password</label>
                        <input type="password" id="password" name="password"
                               class="<?php echo errorClass($errors, "password"); ?>"
                               placeholder="At least 8 characters">
                        <p class="error-message" id="passwordError"><?php echo e(fieldError($errors, "password")); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">Confirm password</label>
                        <input type="password" id="confirm-password"
                               name="confirm-password"
                               class="<?php echo errorClass($errors, "confirm-password"); ?>"
                               placeholder="Re-enter your password">
                        <p class="error-message" id="confirmPasswordError"><?php echo e(fieldError($errors, "confirm-password")); ?></p>
                    </div>

                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="show-password">
                    <label for="show-password">Show password</label>
                </div>

                <p class="form-note">
                    You can log in with either your staff ID or your email
                    address. Keep your security code private.
                </p>

                <div class="checkbox-group">
                    <input type="checkbox" id="agree-terms" name="agree-terms"<?php echo $agreeTerms ? " checked" : ""; ?>>
                    <label for="agree-terms">
                        I agree to handle user data responsibly and follow the
                        platform rules.
                        <span class="error-message" id="agreeTermsError"><?php echo e(fieldError($errors, "agree-terms")); ?></span>
                    </label>
                </div>

                <p class="form-message <?php echo $formMessageClass; ?>" id="registrationMessage"><?php echo e($formMessage); ?></p>

                <div class="button-row">
                    <a class="reset-button" href="create-admin.php">
                        Clear Form
                    </a>
                    <button type="submit" class="submit-button">
                        Register as Administrator
                    </button>
                </div>

            </form>

        </section>

    </main>

    <footer class="site-footer">

        <p>
            <small>&copy; 2026 InternConnect. All rights reserved.</small>
        </p>

    </footer>

    <script src="../Admin_js/admin-registration.js"></script>

</body>

</html>