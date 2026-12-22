<?php

$stats = $stats ?? [];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | InternConnect</title>
</head>

<body>

    <h1>InternConnect Admin Dashboard</h1>

    <p>Welcome to the Administrator Panel.</p>

    <h2>Administrator Navigation</h2>

    <ul>
        <li><a href="admin-users.php">Manage Users</a></li>
        <li><a href="admin-internships.php">Manage Internships</a></li>
        <li><a href="admin-announcements.php">Manage Announcements</a></li>
        <li><a href="admin-invitations.php">Manage Admin Invitations</a></li>
        <li><a href="admin-activity-logs.php">View Activity Logs</a></li>
    </ul>

    <h2>Platform Overview</h2>

    <table border="1" cellpadding="12">

        <tr>
            <th>Category</th>
            <th>Total Records</th>
        </tr>

        <tr>
            <td>Students</td>
            <td><?= htmlspecialchars((string)($stats['students'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <td>Companies</td>
            <td><?= htmlspecialchars((string)($stats['companies'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <td>Faculty Members</td>
            <td><?= htmlspecialchars((string)($stats['faculty'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <td>Administrators</td>
            <td><?= htmlspecialchars((string)($stats['admins'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <td>Pending Internships</td>
            <td><?= htmlspecialchars((string)($stats['pending_internships'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

    </table>

    <hr>

    <form action="admin-logout.php" method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">Log Out</button>
    </form>

</body>

</html>
