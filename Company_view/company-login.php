<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Company Log In | InternConnect</title>
<link rel="stylesheet" href="../Login_css/login.css">
</head>
<body>
<main class="login-page">
<section class="login-card">
<h2>Company Log In</h2>
<?php include "messages.php"; ?>
<form action="../Company_controller/CompanyController.php" method="post" novalidate>
<input type="hidden" name="action" value="login">
<div class="form-group"><label for="type">Account Type</label>
<select id="type" name="account_type"><option value="">Select your account type</option><option value="company">Company or Recruiter</option></select></div>
<div class="form-group"><label for="email">Email</label>
<input type="text" id="email" name="email" value="<?= htmlspecialchars($_COOKIE["company_email"] ?? "") ?>"></div>
<div class="form-group"><label for="password">Password</label>
<input type="password" id="password" name="password"></div>
<label class="remember-me"><input type="checkbox" name="remember"> Remember me</label>
<button class="login-button" type="submit">Log In</button>
</form>
<p class="signup-text"><a href="company-register.php">Create a company account</a></p>
<p class="back-home"><a href="../View/homepage.html">Return to Homepage</a></p>
</section>
</main>
</body>
</html>
