<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/Controllers/FacultyController.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$database = new Database();
$controller = new FacultyController($database->connect());
extract($controller->register());

function old($old, $key)
{
    return htmlspecialchars($old[$key] ?? '', ENT_QUOTES, 'UTF-8');
}

function showError($errors, $key)
{
    if (isset($errors[$key])) {
        echo '<small class="error-message">' . htmlspecialchars($errors[$key]) . '</small>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Registration | InternConnect</title>

     <link rel="icon" type="image/png" href="../Images/favicon-512.png">

    <link rel="stylesheet" href="../Faculty_css/faculty-register.css">
    <script src="../Faculty_js/faculty-register.js" defer></script>
</head>

<body id="top">

    <div class="page-wrapper">

        <header class="site-header">
            <a class="logo" href="../View/homepage.html">
    <img src="../Images/internconnect-logo.png" alt="InternConnect">
</a>

            <nav class="top-nav">
                <a href="../View/homepage.html">Home</a>
                <a href="../View/about.html">About</a>
                <a href="../View/contact.html">Contact</a>
            </nav>
        </header>

        <main class="registration-page">

            <section class="intro-section">
                <p class="section-label">FACULTY &amp; ADVISORS</p>
                <h1>Guide Futures.<br>Build Opportunities.</h1>
                <p>
                    Create your faculty account to help students discover
                    internship opportunities and develop their careers.
                </p>
            </section>

            <section class="registration-card">

                <div class="card-decoration"></div>

                <div class="card-heading">
                    <h2>Create a Faculty Account</h2>
                    <p>Please enter your professional information below.</p>
                </div>

                <form id="facultyForm" action="faculty-register.php" method="post"
                      class="registration-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <?php showError($errors, 'form'); ?>
                    <p><?= htmlspecialchars($success) ?></p>

                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" value="<?= old($old, 'fullName') ?>"
                               placeholder="Enter your full name" required>
                        <?php showError($errors, 'fullName'); ?>
                        <small id="nameError" class="error-message"></small>
                    </div>

                    <div class="form-group">
                        <label for="faculty-id">Faculty / Employee ID</label>
                        <input type="text" id="facultyId" name="facultyId" value="<?= old($old, 'facultyId') ?>"
                               placeholder="Enter your faculty ID" required>
                        <?php showError($errors, 'facultyId'); ?>
                        <small id="idError" class="error-message"></small>
                    </div>

                    <div class="form-group">
                        <label for="university">University Name</label>
                        <input type="text" id="university" name="university" value="<?= old($old, 'university') ?>"
                               placeholder="Enter your university name" required>
                        <?php showError($errors, 'university'); ?>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" required>
                            <option value="">Select your department</option>
                            <option value="CSE" <?= ($old['department'] ?? '') === 'CSE' ? 'selected' : '' ?>>Computer Science and Engineering</option>
                            <option value="EEE" <?= ($old['department'] ?? '') === 'EEE' ? 'selected' : '' ?>>Electrical and Electronic Engineering</option>
                            <option value="BBA" <?= ($old['department'] ?? '') === 'BBA' ? 'selected' : '' ?>>Business Administration</option>
                            <option value="English" <?= ($old['department'] ?? '') === 'English' ? 'selected' : '' ?>>English</option>
                            <option value="Other" <?= ($old['department'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                        <?php showError($errors, 'department'); ?>
                    </div>

                    <div class="form-group">
                        <label for="designation">Designation</label>
                        <select id="designation" name="designation" required>
                            <option value="">Select your designation</option>
                            <option value="Lecturer" <?= ($old['designation'] ?? '') === 'Lecturer' ? 'selected' : '' ?>>Lecturer</option>
                            <option value="Senior Lecturer" <?= ($old['designation'] ?? '') === 'Senior Lecturer' ? 'selected' : '' ?>>Senior Lecturer</option>
                            <option value="Assistant Professor" <?= ($old['designation'] ?? '') === 'Assistant Professor' ? 'selected' : '' ?>>Assistant Professor</option>
                            <option value="Associate Professor" <?= ($old['designation'] ?? '') === 'Associate Professor' ? 'selected' : '' ?>>Associate Professor</option>
                            <option value="Professor" <?= ($old['designation'] ?? '') === 'Professor' ? 'selected' : '' ?>>Professor</option>
                            <option value="Academic Advisor" <?= ($old['designation'] ?? '') === 'Academic Advisor' ? 'selected' : '' ?>>Academic Advisor</option>
                        </select>
                        <?php showError($errors, 'designation'); ?>
                    </div>

                    <div class="form-group">
                        <label for="email">Official Email Address</label>
                        <input type="email" id="email" name="email" value="<?= old($old, 'email') ?>"
                               placeholder="Enter your university email" required>
                        <?php showError($errors, 'email'); ?>
                        <small id="emailError" class="error-message"></small> 
                    </div>

                    <div class="form-group">
                        <label for="phone">Contact Number</label>
                        <input type="text" id="contact" name="contact" value="<?= old($old, 'contact') ?>"
                               placeholder="Enter your contact number" required>
                        <?php showError($errors, 'contact'); ?>
                        <small id="contactError" class="error-message"></small>
                    </div>

                    <div class="form-group">
                        <label for="expertise">Area of Expertise</label>
                        <textarea id="expertise" name="expertise" rows="3"
                                  placeholder="e.g. Software Engineering, AI"><?= old($old, 'expertise') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                               placeholder="Create a password"
                               minlength="8" required>
                        <?php showError($errors, 'password'); ?>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" id="confirm-password"
                               name="confirm_password"
                               placeholder="Re-enter your password" required>
                        <?php showError($errors, 'confirm_password'); ?>
                        <small id="passwordError" class="error-message"></small>
                    </div>

                    <div class="form-actions">
                        <button type="submit">Register as Faculty / Advisor</button>
                    </div>

                </form>

                <div class="card-footer">
                    <p>Already have an account?
                        <a href="../View/login.php">Log In</a>
                    </p>

                    <p>
                        <a href="../View/registration-choice.html">
                            Back to Account Type Selection
                        </a>
                    </p>

                    <p>
                        <a href="../View/homepage.html">Back to Homepage</a>
                    </p>
                </div>

            </section>

        </main>

        <footer class="site-footer">
            <p>&copy; 2026 InternConnect. All rights reserved.</p>
        </footer>

        <a href="#top" class="back-to-top" aria-label="Back to top">
            &uarr;
        </a>

    </div>

</body>
</html>
