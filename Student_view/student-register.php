<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/Controllers/StudentController.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$database   = new Database();
$controller = new StudentController($database->connect());
$result  = $controller->register();
$errors  = $result['errors'];
$success = $result['success'];

function showError($errors, $field)
{
    if (isset($errors[$field])) {
        echo '<p class="server-error" style="color:#c0392b;font-size:13px;margin-top:4px;">'
            . htmlspecialchars($errors[$field]) . '</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | InternConnect</title>

     <link rel="icon" type="image/png" href="../Images/favicon-512.png">

    <link rel="stylesheet" href="../Student_css/student-register.css">
</head>

<body>

    <header class="site-header">

        <div class="header-container">

            <a class="logo" href="../View/homepage.html">
    <img src="../Images/internconnect-logo.png" alt="InternConnect">
</a>

            <nav class="navigation">
                <a href="../View/homepage.html">Home</a>
                <a href="../View/internships.html">Internships</a>
                <a href="../View/about.html">About</a>
                <a href="../View/contact.html">Contact</a>
            </nav>

            <a href="../View/login.php" class="login-link">
                Log In
            </a>

        </div>

    </header>


    <main class="page-container">

        <section class="welcome-panel">

            <div class="panel-badge">
                Student Registration
            </div>

            <div class="decorative-circle circle-one"></div>
            <div class="decorative-circle circle-two"></div>

            <div class="welcome-content">

                <p class="eyebrow">
                    BEGIN YOUR JOURNEY
                </p>

                <h1>
                    Build Your Career with InternConnect
                </h1>

                <p>
                    Create your student account to discover internships,
                    apply for opportunities and track your applications.
                </p>

                <div class="benefit-list">
                    <p>Find suitable internship opportunities</p>
                    <p>Create your professional profile</p>
                    <p>Track your applications</p>
                    <p>Connect with companies and advisors</p>
                </div>

            </div>

        </section>


        <section class="form-panel">

            <div class="form-card">

                <div class="form-heading">

                    <p class="eyebrow">
                        CREATE YOUR ACCOUNT
                    </p>

                    <h2>
                        Student Registration
                    </h2>

                    <p>
                        Please complete the form below to register as a student.
                    </p>

                </div>


                <!-- Student Registration Form -->
                <form id="studentRegistrationForm" action="" method="post" novalidate>

                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">


                    <div class="form-row">

                        <div class="form-group">

                            <label for="first-name">
                                First Name <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="first-name"
                                name="first-name"
                                value="<?= htmlspecialchars($_POST['first-name'] ?? '') ?>"
                                placeholder="Enter your first name"
                                required
                            >

                            <!-- JavaScript error message -->
                            <p id="firstNameError"></p>

                        <?php showError($errors, 'first-name'); ?>

                        </div>


                        <div class="form-group">

                            <label for="last-name">
                                Last Name <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="last-name"
                                name="last-name"
                                value="<?= htmlspecialchars($_POST['last-name'] ?? '') ?>"
                                placeholder="Enter your last name"
                                required
                            >

                            <!-- JavaScript error message -->
                            <p id="lastNameError"></p>

                        <?php showError($errors, 'last-name'); ?>

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="username">
                            Username <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                placeholder="Choose a username"
                            required
                        >

                    <p id="usernameAvailability"></p>
                        <?php showError($errors, 'username'); ?>

                        </div>


                    <div class="form-group">

                        <label for="university-email">
                            University Email <span>*</span>
                        </label>

                        <input
                            type="email"
                            id="university-email"
                            name="university-email"
                            value="<?= htmlspecialchars($_POST['university-email'] ?? '') ?>"
                                placeholder="yourname@aiub.edu"
                            required
                        >

                        <!-- JavaScript error message -->
                        <p id="universityEmailError"></p>

                    <p id="emailAvailability"></p>
                        <?php showError($errors, 'university-email'); ?>

                        </div>


                    <div class="form-group">

                        <label for="personal-email">
                            Personal Email <span>*</span>
                        </label>

                        <input
                            type="email"
                            id="personal-email"
                            name="personal-email"
                            value="<?= htmlspecialchars($_POST['personal-email'] ?? '') ?>"
                                placeholder="example@gmail.com"
                            required
                        >

                        <!-- JavaScript error message -->
                        <p id="personalEmailError"></p>

                    <?php showError($errors, 'personal-email'); ?>

                        </div>


                    <div class="form-group">

                        <label for="student-id">
                            Student ID <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="student-id"
                            name="student-id"
                            value="<?= htmlspecialchars($_POST['student-id'] ?? '') ?>"
                                placeholder="Enter your AIUB student ID"
                            required
                        >

                    <p id="studentIdAvailability"></p>
                        <?php showError($errors, 'student-id'); ?>

                        </div>


                    <div class="form-group">

                        <label for="program">
                            Department or Programme <span>*</span>
                        </label>

                        <select
                            id="program"
                            name="program"
                            required
                        >

                            <option value="">
                                Select your programme
                            </option>

                            <option value="bba" <?= (($_POST['program'] ?? '') === 'bba') ? 'selected' : '' ?>>
                                Bachelor of Business Administration
                            </option>

                            <option value="cse" <?= (($_POST['program'] ?? '') === 'cse') ? 'selected' : '' ?>>
                                Bachelor of Science in Computer Science and Engineering
                            </option>

                            <option value="eee" <?= (($_POST['program'] ?? '') === 'eee') ? 'selected' : '' ?>>
                                Bachelor of Science in Electrical and Electronic Engineering
                            </option>

                            <option value="coe" <?= (($_POST['program'] ?? '') === 'coe') ? 'selected' : '' ?>>
                                Bachelor of Science in Computer Engineering
                            </option>

                            <option value="ipe" <?= (($_POST['program'] ?? '') === 'ipe') ? 'selected' : '' ?>>
                                Bachelor of Science in Industrial and Production Engineering
                            </option>

                            <option value="architecture" <?= (($_POST['program'] ?? '') === 'architecture') ? 'selected' : '' ?>>
                                Bachelor of Architecture
                            </option>

                            <option value="pharmacy" <?= (($_POST['program'] ?? '') === 'pharmacy') ? 'selected' : '' ?>>
                                Bachelor of Pharmacy
                            </option>

                            <option value="data-science" <?= (($_POST['program'] ?? '') === 'data-science') ? 'selected' : '' ?>>
                                Bachelor of Science in Data Science
                            </option>

                            <option value="cyber-security" <?= (($_POST['program'] ?? '') === 'cyber-security') ? 'selected' : '' ?>>
                                Bachelor of Science in Computer Network and Cyber Security
                            </option>

                            <option value="english" <?= (($_POST['program'] ?? '') === 'english') ? 'selected' : '' ?>>
                                Bachelor of Arts in English
                            </option>

                            <option value="law" <?= (($_POST['program'] ?? '') === 'law') ? 'selected' : '' ?>>
                                Bachelor of Laws
                            </option>

                            <option value="economics" <?= (($_POST['program'] ?? '') === 'economics') ? 'selected' : '' ?>>
                                Bachelor of Social Science in Economics
                            </option>

                            <option value="journalism" <?= (($_POST['program'] ?? '') === 'journalism') ? 'selected' : '' ?>>
                                Bachelor of Social Science in Journalism and Mass Communication
                            </option>

                        </select>

                    <?php showError($errors, 'program'); ?>

                        </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label for="study-year">
                                Current Study Year <span>*</span>
                            </label>

                            <select
                                id="study-year"
                                name="study-year"
                                required
                            >

                                <option value="">
                                    Select study year
                                </option>

                                <option value="first-year" <?= (($_POST['study-year'] ?? '') === 'first-year') ? 'selected' : '' ?>>
                                    First Year
                                </option>

                                <option value="second-year" <?= (($_POST['study-year'] ?? '') === 'second-year') ? 'selected' : '' ?>>
                                    Second Year
                                </option>

                                <option value="third-year" <?= (($_POST['study-year'] ?? '') === 'third-year') ? 'selected' : '' ?>>
                                    Third Year
                                </option>

                                <option value="fourth-year" <?= (($_POST['study-year'] ?? '') === 'fourth-year') ? 'selected' : '' ?>>
                                    Fourth Year
                                </option>

                            </select>

                        <?php showError($errors, 'study-year'); ?>

                        </div>


                        <div class="form-group">

                            <label for="graduation-year">
                                Expected Graduation Year <span>*</span>
                            </label>

                            <select
                                id="graduation-year"
                                name="graduation-year"
                                required
                            >

                                <option value="">
                                    Select year
                                </option>

                                <option value="2026" <?= (($_POST['graduation-year'] ?? '') === '2026') ? 'selected' : '' ?>>2026</option>
                                <option value="2027" <?= (($_POST['graduation-year'] ?? '') === '2027') ? 'selected' : '' ?>>2027</option>
                                <option value="2028" <?= (($_POST['graduation-year'] ?? '') === '2028') ? 'selected' : '' ?>>2028</option>
                                <option value="2029" <?= (($_POST['graduation-year'] ?? '') === '2029') ? 'selected' : '' ?>>2029</option>
                                <option value="2030" <?= (($_POST['graduation-year'] ?? '') === '2030') ? 'selected' : '' ?>>2030</option>

                            </select>

                        <?php showError($errors, 'graduation-year'); ?>

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="contact-number">
                            Contact Number <span>*</span>
                        </label>

                        <input
                            type="tel"
                            id="contact-number"
                            name="contact-number"
                            value="<?= htmlspecialchars($_POST['contact-number'] ?? '') ?>"
                                placeholder="01XXXXXXXXX"
                            pattern="[0-9]{11}"
                            required
                        >

                        <!-- JavaScript error message -->
                        <p id="phoneError"></p>

                    <?php showError($errors, 'contact-number'); ?>

                        </div>


                    <div class="form-group">

                        <label for="current-address">
                            Current Address <span>*</span>
                        </label>

                        <textarea
                            id="current-address"
                            name="current-address"
                            rows="3"
                            placeholder="Enter your current address"
                            required
                        ><?= htmlspecialchars($_POST['current-address'] ?? '') ?></textarea>

                    <?php showError($errors, 'current-address'); ?>

                        </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label for="city">
                                City <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="city"
                                name="city"
                                value="<?= htmlspecialchars($_POST['city'] ?? '') ?>"
                                placeholder="For example: Dhaka"
                                required
                            >

                        <?php showError($errors, 'city'); ?>

                        </div>


                        <div class="form-group">

                            <label for="country">
                                Country <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="country"
                                name="country"
                                value="<?= htmlspecialchars($_POST['country'] ?? 'Bangladesh') ?>"
                                required
                            >

                        <?php showError($errors, 'country'); ?>

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="skills">
                            Skills
                        </label>

                        <textarea
                            id="skills"
                            name="skills"
                            rows="4"
                            placeholder="For example: HTML, CSS, JavaScript"
                        ><?= htmlspecialchars($_POST['skills'] ?? '') ?></textarea>

                    <?php showError($errors, 'skills'); ?>

                        </div>


                    <div class="form-group">

                        <label for="password">
                            Password <span>*</span>
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a password"
                            required
                        >

                        <!-- JavaScript error message -->
                        <p id="passwordError"></p>

                    <?php showError($errors, 'password'); ?>

                        </div>


                    <div class="form-group">

                        <label for="confirm-password">
                            Confirm Password <span>*</span>
                        </label>

                        <input
                            type="password"
                            id="confirm-password"
                            name="confirm-password"
                            placeholder="Confirm your password"
                            required
                        >

                        <!-- JavaScript error message -->
                        <p id="confirmPasswordError"></p>

                    <?php showError($errors, 'confirm-password'); ?>

                        </div>


                    <div class="terms-box">

                        <input
                            type="checkbox"
                            id="terms"
                            name="terms"
                            required
                        >

                        <label for="terms">
                            I agree to the terms and conditions.
                        </label>

                    </div>


                    <!-- Overall JavaScript validation message -->
                    <?php showError($errors, 'terms'); ?>
                    <?php showError($errors, 'form'); ?>
                    <p id="registrationMessage"><?php
                        if ($success) { echo 'Registration Successful!'; }
                        elseif (!empty($errors)) { echo 'Please correct the errors before submitting the form.'; }
                    ?></p>


                    <div class="button-row">

                        <button
                            type="reset"
                            class="reset-button"
                        >
                            Clear Form
                        </button>

                        <button
                            type="submit"
                            class="submit-button"
                        >
                            Create Student Account
                        </button>

                    </div>

                </form>


                <p class="bottom-link">

                    Already have an account?

                    <a href="../View/login.php">
                        Log in here
                    </a>

                </p>


                <p class="bottom-link">

                    <a href="../View/registration-choice.html">
                        Choose a different account type
                    </a>

                </p>

            </div>

        </section>

    </main>


    <footer class="site-footer">

        <p>

            <small>
                &copy; 2026 InternConnect. All rights reserved.
            </small>

        </p>

    </footer>


    <!-- Student Registration JavaScript -->
    <script src="../Student_js/student-registration.js"></script>
    <script src="../Student_js/student-availability.js"></script>

</body>

</html>