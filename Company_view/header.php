<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["company_id"])) { header("Location: company-login.php"); exit; }
function e($v) { return htmlspecialchars((string)$v); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Company Portal | InternConnect</title>
<link rel="stylesheet" href="../Company_css/company-portal.css">
<script src="../Company_js/company-portal.js" defer></script>
</head>
<body>
<nav>
<b><?= e($_SESSION["company_name"]) ?></b>
<a href="company-dashboard.php">Internships</a>
<a href="internship-form.php">Post internship</a>
<a href="applicants.php">Applicants</a>
<a href="company-profile.php">Profile</a>
<a href="../View/homepage.html">Home</a>
<form action="../Company_controller/CompanyController.php" method="post"><input type="hidden" name="action" value="logout"><button>Log out</button></form>
</nav>
<main>
<?php include "messages.php"; ?>
