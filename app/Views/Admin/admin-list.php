
<?php
$admins = $admins ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Management | InternConnect</title>

    <meta name="csrf-token"
          content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <meta name="current-admin-id"
          content="<?= htmlspecialchars((string) $_SESSION['user_id'], ENT_QUOTES, 'UTF-8') ?>">
</head>

<body>

    <h2>Administrator Management</h2>

    <p>View, search and manage administrator accounts.</p>

    <form id="admin-search-form">
        <input
            type="search"
            id="admin-search"
            placeholder="Search by name, email, staff ID or role"
        >

        <button type="submit">Search</button>
        <button type="button" id="clear-admin-search">Clear</button>
    </form>

    <p id="admin-ajax-message" aria-live="polite"></p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Staff ID</th>
                <th>Email</th>
                <th>Role</th>
                <th>Account Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="admins-table-body">

            <?php if (!empty($admins)): ?>

                <?php foreach ($admins as $admin): ?>

                    <tr data-user-id="<?= htmlspecialchars((string) $admin['user_id']) ?>">

                        <td><?= htmlspecialchars((string) $admin['admin_id']) ?></td>

                        <td><?= htmlspecialchars($admin['full_name']) ?></td>

                        <td><?= htmlspecialchars($admin['staff_id']) ?></td>

                        <td><?= htmlspecialchars($admin['email']) ?></td>

                        <td><?= htmlspecialchars($admin['admin_role']) ?></td>

                        <td class="admin-status">
                            <?= htmlspecialchars($admin['account_status']) ?>
                        </td>

                        <td>
                            <?php if ((int) $admin['user_id'] === (int) $_SESSION['user_id']): ?>

                                <small>Your account — protected</small>

                            <?php elseif ($admin['account_status'] === 'active' || $admin['account_status'] === 'suspended'): ?>

                                <select class="admin-status-select">
                                    <option value="active"
                                        <?= $admin['account_status'] === 'active' ? 'selected' : '' ?>>
                                        Active
                                    </option>

                                    <option value="suspended"
                                        <?= $admin['account_status'] === 'suspended' ? 'selected' : '' ?>>
                                        Suspended
                                    </option>
                                </select>

                                <button
                                    type="button"
                                    class="update-admin-status"
                                    data-user-id="<?= htmlspecialchars((string) $admin['user_id']) ?>">
                                    Update
                                </button>

                            <?php else: ?>

                                <small>Pending account</small>

                            <?php endif; ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No administrator records found.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

    <p>
        <a href="admin-dashboard.php">Back to Dashboard</a>
    </p>

    <script src="Admin_js/admin-list.js"></script>

</body>
</html>
