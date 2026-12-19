<?php
$internships = $internships ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Management | InternConnect</title>
</head>
<body>

    <h1>Internship Management</h1>

    <p>Review, approve, and manage internship posts.</p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Internship ID</th>
                <th>Internship Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Type</th>
                <th>Duration</th>
                <th>Stipend</th>
                <th>Application Deadline</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($internships)): ?>

                <?php foreach ($internships as $internship): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars((string)$internship['internship_id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($internship['title']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($internship['company_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($internship['location'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($internship['internship_type'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($internship['duration'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string)($internship['stipend'] ?? '')) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($internship['application_deadline'] ?? '') ?>
                        </td>

                        <td>
    <?= htmlspecialchars($internship['status']) ?>
</td>

<td>
    <?php if ($internship['status'] === 'pending'): ?>

        <form method="POST" action="admin-internships.php">
            <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>

            <input
                type="hidden"
                name="internship_id"
                value="<?= htmlspecialchars((string)$internship['internship_id']) ?>"
            >

            <button type="submit" name="status" value="approved">
                Approve
            </button>

            <button type="submit" name="status" value="rejected">
                Reject
            </button>

        </form>

    <?php else: ?>

        No action available

    <?php endif; ?>
</td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="10">No internship posts found.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</body>
</html>