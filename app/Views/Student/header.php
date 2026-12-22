<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | InternConnect</title>
    <link rel="icon" type="image/png" href="Images/favicon-512.png">
    <link rel="stylesheet" href="Student_css/student-dashboard.css">
</head>
<body>

<header class="top-bar">
    <a href="View/homepage.html" class="brand">
        <img src="Images/internconnect-logo.png" alt="InternConnect">
    </a>
    <nav>
        <a href="student-dashboard.php">Dashboard</a>
        <a href="student-internships.php">Internships</a>
        <a href="student-applications.php">My Applications</a>
        <a href="student-profile.php">Profile</a>
        <a href="student-logout.php" class="logout">Log Out</a>
    </nav>
</header>

<main class="container">
<?php $flash = getFlash(); if ($flash): ?>
    <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>