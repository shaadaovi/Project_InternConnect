<?php

$logs = $logs ?? [];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Activity Logs | InternConnect</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }

        .empty-message {
            padding: 20px;
        }
    </style>
</head>

<body>

    <h1>Administrator Activity Logs</h1>

    <p>Review recent activities performed by administrators.</p>

    <p>
        <a href="admin-dashboard.php">Back to Dashboard</a>
    </p>

    <p>
        Showing the latest <?= count($logs) ?> activity records.
    </p>

    <table>

        <thead>
            <tr>
                <th>Log ID</th>
                <th>Admin ID</th>
                <th>Administrator</th>
                <th>Action</th>
                <th>Description</th>
                <th>Target Type</th>
                <th>Target ID</th>
                <th>IP Address</th>
                <th>Date and Time</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($logs)): ?>

                <?php foreach ($logs as $log): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars((string)$log['log_id'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string)($log['admin_id'] ?? 'N/A'), ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($log['admin_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($log['action'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($log['description'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($log['target_type'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string)($log['target_id'] ?? 'N/A'), ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($log['ip_address'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($log['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="empty-message">
                        No administrator activities have been recorded yet.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>

</html>
