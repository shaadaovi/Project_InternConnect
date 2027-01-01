<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/Controllers/CompanyController.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$database = new Database();
$controller = new CompanyController($database->connect());
extract($controller->register());

$registered = !empty($_SESSION['company_registered']);
unset($_SESSION['company_registered']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Company Registration | InternConnect</title>

    <link rel="icon" type="image/png" href="../Images/favicon-512.png">

    <link rel="stylesheet" href="../Company_css/company-registration.css">
    <script src="../Company_js/company-register.js" defer></script>
</head>

<body id="top">

    <header class="company-header">
        <a class="brand-logo" href="../View/homepage.html">
            <img src="../Images/internconnect-logo.png" alt="InternConnect">
        </a>

        <nav class="company-nav">
            <a href="../View/homepage.html">Home</a>
            <a href="../View/about.html">About</a>
            <a href="../View/contact.html">Contact</a>
            <a href="../View/login.php" class="nav-login">Log In</a>
        </nav>
    </header>

    <main class="company-page">

        <section class="page-intro">
            <p class="eyebrow">FOR COMPANIES &amp; RECRUITERS</p>

            <h1>Meet your <span>future talent.</span></h1>

            <p class="intro-description">
                Join InternConnect to share internship opportunities,
                connect with university students, and discover emerging talent.
            </p>
        </section>

        <div class="registration-layout">

            <!-- Company information panel -->

            <aside class="benefit-panel">

                <div class="panel-symbol">IC</div>

                <h2>Build your next generation of talent.</h2>

                <p>
                    Create your company profile and connect with students
                    who are ready to learn, contribute, and grow.
                </p>

                <div class="benefit-item">
                    <span class="benefit-number">01</span>
                    <div>
                        <h3>Reach student talent</h3>
                        <p>Introduce your organization to university students.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <span class="benefit-number">02</span>
                    <div>
                        <h3>Share opportunities</h3>
                        <p>Present internship openings and entry-level roles.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <span class="benefit-number">03</span>
                    <div>
                        <h3>Grow your network</h3>
                        <p>Build connections with students and faculty.</p>
                    </div>
                </div>

                <p class="panel-note">
                    Your next great intern could be one connection away.
                </p>

            </aside>

            <!-- Registration form -->

            <section class="form-panel">

                <div class="form-heading">
                    <p class="form-step">COMPANY ACCOUNT / REGISTRATION</p>
                    <h2>Register your organization</h2>
                    <p>Complete the details below to create your company profile.</p>
                </div>

                <?php foreach ($errors as $error): ?>
                    <p style="color:#c0392b"><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
                <?php if ($registered): ?>
                    <p style="color:#1e8449">Account created. <a href="../View/login.php">Log in here</a>.</p>
                <?php endif; ?>
<form id="companyForm" action="company-register.php"
                      method="post" class="company-form" novalidate>
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="form-section-title">
                        <span>01</span>
                        <h3>Organization details</h3>
                    </div>

                    <div class="field-group">
                        <label for="company-name">Company Name</label>
                        <input type="text" id="company-name"
                               name="company_name" value="<?= htmlspecialchars($old["company_name"] ?? "") ?>"
                               placeholder="e.g. ABC Technologies Ltd."
                               required>
                    </div>

                    <div class="field-group">
                        <label for="industry">Industry</label>
                        <select id="industry" name="industry" required>
                            <option value="">Choose an industry</option>
                            <option value="Information Technology" <?= ($old["industry"] ?? "") === "Information Technology" ? "selected" : "" ?>>Information Technology</option>
                            <option value="Software Development" <?= ($old["industry"] ?? "") === "Software Development" ? "selected" : "" ?>>Software Development</option>
                            <option value="Finance" <?= ($old["industry"] ?? "") === "Finance" ? "selected" : "" ?>>Finance and Banking</option>
                            <option value="Education" <?= ($old["industry"] ?? "") === "Education" ? "selected" : "" ?>>Education</option>
                            <option value="Healthcare" <?= ($old["industry"] ?? "") === "Healthcare" ? "selected" : "" ?>>Healthcare</option>
                            <option value="Marketing" <?= ($old["industry"] ?? "") === "Marketing" ? "selected" : "" ?>>Marketing and Advertising</option>
                            <option value="Manufacturing" <?= ($old["industry"] ?? "") === "Manufacturing" ? "selected" : "" ?>>Manufacturing</option>
                            <option value="Other" <?= ($old["industry"] ?? "") === "Other" ? "selected" : "" ?>>Other</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="website">Company Website</label>
                        <input type="text" id="website" name="website" value="<?= htmlspecialchars($old["website"] ?? "") ?>"
                               placeholder="https://www.example.com">
                        <small id="websiteError" class="error-message"></small>
                    </div>

                    <div class="field-group">
                        <label for="company-size">Company Size</label>
                        <select id="company-size" name="company_size" required>
                            <option value="">Select company size</option>
                            <option value="1-10" <?= ($old["company_size"] ?? "") === "1-10" ? "selected" : "" ?>>1–10 employees</option>
                            <option value="11-50" <?= ($old["company_size"] ?? "") === "11-50" ? "selected" : "" ?>>11–50 employees</option>
                            <option value="51-200" <?= ($old["company_size"] ?? "") === "51-200" ? "selected" : "" ?>>51–200 employees</option>
                            <option value="201-500" <?= ($old["company_size"] ?? "") === "201-500" ? "selected" : "" ?>>201–500 employees</option>
                            <option value="500+" <?= ($old["company_size"] ?? "") === "500+" ? "selected" : "" ?>>More than 500 employees</option>
                        </select>
                    </div>

                    <div class="field-group full-width">
                        <label for="address">Company Address</label>
                        <textarea id="address" name="address" rows="2"
                                  placeholder="Enter your office address"
                                  required><?= htmlspecialchars($old["address"] ?? "") ?></textarea>
                        <small id="addressError" class="error-message"></small>
                    </div>

                    <div class="field-group full-width">
                        <label for="description">About the Company</label>
                        <textarea id="description" name="description" rows="3"
                                  placeholder="Briefly describe your organization and what it does"><?= htmlspecialchars($old["description"] ?? "") ?></textarea>
                    </div>

                    <div class="form-section-title">
                        <span>02</span>
                        <h3>Recruiter information</h3>
                    </div>

                    <div class="field-group">
                        <label for="recruiter-name">Recruiter / Contact Name</label>
                        <input type="text" id="recruiter-name"
                               name="recruiter_name" value="<?= htmlspecialchars($old["recruiter_name"] ?? "") ?>"
                               placeholder="Enter full name" required>
                        <small id="nameError" class="error-message"></small>
                    </div>

                    <div class="field-group">
                        <label for="designation">Job Title / Designation</label>
                        <input type="text" id="designation" name="designation" value="<?= htmlspecialchars($old["designation"] ?? "") ?>"
                               placeholder="e.g. HR Manager" required>
                    </div>

                    <div class="field-group">
                        <label for="email">Official Email Address</label>
                        <input type="text" id="email" name="email" value="<?= htmlspecialchars($old["email"] ?? "") ?>"
                               placeholder="name@company.com" required>
                        <small id="emailError" class="error-message"></small>
                    </div>

                    <div class="field-group">
                        <label for="phone">Contact Number</label>
                        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($old["phone"] ?? "") ?>"
                               placeholder="Enter phone number" required>
                        <small id="phoneError" class="error-message"></small>
                    </div>

                    <div class="form-section-title">
                        <span>03</span>
                        <h3>Account security</h3>
                    </div>

                    <div class="field-group">
                        <label for="password">Create Password</label>
                        <input type="password" id="password" name="password"
                               placeholder="At least 8 characters"
                               minlength="8" required>
                    </div>

                    <div class="field-group">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" id="confirm-password"
                               name="confirm_password"
                               placeholder="Re-enter your password" required>
                        <small id="passwordError" class="error-message"></small>
                    </div>

                    <div class="terms-note full-width">
                        By registering, you confirm that the information
                        provided is accurate and that you are authorized
                        to represent this organization.
                    </div>

                    <div class="submit-area full-width">
                        <button type="submit">
                            Create Company Account <span>&rarr;</span>
                        </button>

                        <p>Already registered?
                            <a href="../View/login.php">Log in here</a>
                        </p>
                    </div>

                </form>

                <div class="bottom-links">
                    <a href="../View/registration-choice.html">
                        &larr; Back to account types
                    </a>
                    <a href="../View/homepage.html">Home</a>
                </div>

            </section>

        </div>

    </main>

    <footer class="company-footer">
        <p>&copy; 2026 InternConnect. Connecting students with opportunities.</p>
    </footer>

    <a href="#top" class="scroll-top" aria-label="Back to top">&uarr;</a>

</body>
</html>