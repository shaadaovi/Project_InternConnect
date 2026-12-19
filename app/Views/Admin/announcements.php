<?php
$announcements = $announcements ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcement Management | InternConnect</title>
</head>
<body>

    <h1>Announcement Management</h1>

    <p>Create and manage announcements for InternConnect users.</p>
    <h2>Create New Announcement</h2>

<form method="POST" action="admin-announcements.php">
    <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>

    <div>
        <label>Announcement Title:</label><br>
        <input
            type="text"
            name="title"
            required
            maxlength="255"
            placeholder="Enter announcement title"
        >
    </div>

    <br>

    <div>
        <label>Announcement Message:</label><br>
        <textarea
            name="message"
            rows="5"
            required
            placeholder="Write your announcement here..."
        ></textarea>
    </div>

    <br>

    <div>
        <label>Target Audience:</label><br>

        <select name="audience" required>
            <option value="">Select Audience</option>
            <option value="all">All Users</option>
            <option value="students">Students</option>
            <option value="companies">Companies</option>
            <option value="faculty">Faculty</option>
        </select>
    </div>

    <br>

    <button type="submit" name="create_announcement">
        Publish Announcement
    </button>

</form>

<hr>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Message</th>
                <th>Audience</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Created At</th>
                <th>Published At</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($announcements)): ?>

                <?php foreach ($announcements as $announcement): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars((string)$announcement['announcement_id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($announcement['title']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($announcement['message']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($announcement['audience']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($announcement['status']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($announcement['admin_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($announcement['created_at']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($announcement['published_at'] ?? '') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">No announcements found.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</body>
</html>