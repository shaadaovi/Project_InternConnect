<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard | InternConnect</title>
    <link rel="stylesheet" href="Student_css/student-dashboard.css">
</head>
<body>
    <h1>Welcome, <?= htmlspecialchars($profile['full_name']) ?></h1>
    <p><?= htmlspecialchars($lastVisit ? "Last visit: $lastVisit" : "This is your first visit.") ?></p>

    <ul>
        <li>Email: <?= htmlspecialchars($profile['email']) ?></li>
        <li>Faculty ID: <?= htmlspecialchars($profile['employee_id'] ?? '') ?></li>
        <li>University: <?= htmlspecialchars($profile['university'] ?? '') ?></li>
        <li>Department: <?= htmlspecialchars($profile['department'] ?? '') ?></li>
        <li>Designation: <?= htmlspecialchars($profile['designation'] ?? '') ?></li>
    </ul>

    <p><a href="faculty-profile.php">Edit profile</a> | <a href="View/homepage.html">Home</a> | <a href="faculty-logout.php">Log out</a></p>
</body>
</html>
