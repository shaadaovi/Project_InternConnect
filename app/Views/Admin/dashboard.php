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

    <h2>Platform Overview</h2>

    <table border="1" cellpadding="12">
        <tr>
            <th>Category</th>
            <th>Total Records</th>
        </tr>

        <tr>
            <td>Students</td>
            <td><?= htmlspecialchars((string)($stats['students'] ?? 0)) ?></td>
        </tr>

        <tr>
            <td>Companies</td>
            <td><?= htmlspecialchars((string)($stats['companies'] ?? 0)) ?></td>
        </tr>

        <tr>
            <td>Faculty Members</td>
            <td><?= htmlspecialchars((string)($stats['faculty'] ?? 0)) ?></td>
        </tr>

        <tr>
            <td>Administrators</td>
            <td><?= htmlspecialchars((string)($stats['admins'] ?? 0)) ?></td>
        </tr>

        <tr>
            <td>Pending Internships</td>
            <td><?= htmlspecialchars((string)($stats['pending_internships'] ?? 0)) ?></td>
        </tr>
    </table>

</body>
</html>
