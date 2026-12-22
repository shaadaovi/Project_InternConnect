
<?php
$announcements = $announcements ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <title>Announcement Management | InternConnect</title>
</head>
<body>

    <h1>Announcement Management</h1>

    <p>Create and manage announcements for InternConnect users.</p>

    <h2 id="announcement-form-heading">Create New Announcement</h2>

    <form id="announcement-form">

        <input
            type="hidden"
            id="announcement-id"
            name="announcement_id"
            value=""
        >

        <div>
            <label for="announcement-title">Announcement Title:</label><br>

            <input
                type="text"
                id="announcement-title"
                name="title"
                required
                maxlength="200"
                placeholder="Enter announcement title"
            >
        </div>

        <br>

        <div>
            <label for="announcement-message">Announcement Message:</label><br>

            <textarea
                id="announcement-message"
                name="message"
                rows="5"
                required
                placeholder="Write your announcement here..."
            ></textarea>
        </div>

        <br>

        <div>
            <label for="announcement-audience">Target Audience:</label><br>

            <select
                id="announcement-audience"
                name="audience"
                required
            >
                <option value="">Select Audience</option>
                <option value="all">All Users</option>
                <option value="students">Students</option>
                <option value="companies">Companies</option>
                <option value="faculty">Faculty</option>
            </select>
        </div>

        <br>

        <button type="submit" id="publish-announcement">
            Publish Announcement
        </button>

        <button type="button" id="cancel-edit" hidden>
            Cancel Edit
        </button>

    </form>

    <p id="announcement-feedback" role="status"></p>

    <hr>

    <h2>All Announcements</h2>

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
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="announcement-table-body">

            <?php if (!empty($announcements)): ?>

                <?php foreach ($announcements as $announcement): ?>

                    <tr>
                        <td><?= htmlspecialchars((string) $announcement['announcement_id']) ?></td>

                        <td><?= htmlspecialchars($announcement['title']) ?></td>

                        <td><?= htmlspecialchars($announcement['message']) ?></td>

                        <td><?= htmlspecialchars($announcement['audience']) ?></td>

                        <td><?= htmlspecialchars($announcement['status']) ?></td>

                        <td><?= htmlspecialchars($announcement['admin_name']) ?></td>

                        <td><?= htmlspecialchars($announcement['created_at']) ?></td>

                        <td><?= htmlspecialchars($announcement['published_at'] ?? '') ?></td>

                        <td>
                            <?php if ($announcement['status'] !== 'archived'): ?>

                                <button
                                    type="button"
                                    class="edit-announcement"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    class="archive-announcement"
                                >
                                    Archive
                                </button>

                            <?php else: ?>

                                Archived

                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9">No announcements found.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <script src="Admin_js/admin-announcements.js"></script>

</body>
</html>
