<?php
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

$totalApplications = array_sum($stats);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | InternConnect</title>
    <link rel="icon" type="image/png" href="Images/favicon-512.png">
    <link rel="stylesheet" href="Student_css/student-dashboard.css">
</head>
<body>

<header class="top-bar">
    <a href="View/homepage.html" class="brand">
        <img src="Images/internconnect-logo.png" alt="InternConnect">
    </a>
    <nav>
        <a href="View/homepage.html">Home</a>
        <a href="student-internships.php">Internships</a>
        <a href="student-applications.php">My Applications</a>
        <a href="student-profile.php">Profile</a>
        <a href="student-logout.php" class="logout">Log Out</a>
    </nav>
</header>

<main class="container">

    <h1>Welcome, <?= e($profile['first_name']) ?>!</h1>
    <p class="muted">Student ID: <?= e($profile['university_student_id']) ?> &middot; <?= e($profile['email']) ?></p>
    <?php if (!empty($lastVisit)): ?>
        <p class="muted">Your last visit: <?= e($lastVisit) ?></p>
    <?php endif; ?>

    <section class="cards">
        <div class="card"><span><?= (int) $totalApplications ?></span>Applications</div>
        <div class="card"><span><?= (int) ($stats['submitted'] ?? 0) ?></span>Submitted</div>
        <div class="card"><span><?= (int) ($stats['shortlisted'] ?? 0) ?></span>Shortlisted</div>
        <div class="card"><span><?= (int) ($stats['accepted'] ?? 0) ?></span>Accepted</div>
    </section>

    <section class="panel">
        <h2>My Profile</h2>
        <table>
            <tr><th>Name</th><td><?= e($profile['first_name'] . ' ' . $profile['last_name']) ?></td></tr>
            <tr><th>Username</th><td><?= e($profile['username']) ?></td></tr>
            <tr><th>Personal email</th><td><?= e($profile['personal_email']) ?></td></tr>
            <tr><th>Program</th><td><?= e($profile['program']) ?></td></tr>
            <tr><th>Study year</th><td><?= e($profile['study_year']) ?></td></tr>
            <tr><th>Graduation year</th><td><?= e($profile['graduation_year']) ?></td></tr>
            <tr><th>Phone</th><td><?= e($profile['contact_number']) ?></td></tr>
            <tr><th>Address</th><td><?= e($profile['current_address']) ?>, <?= e($profile['city']) ?>, <?= e($profile['country']) ?></td></tr>
            <tr><th>Skills</th><td><?= e($profile['skills']) ?></td></tr>
        </table>
    </section>

</main>

</body>
</html>