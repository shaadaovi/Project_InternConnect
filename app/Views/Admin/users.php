<?php

$users = $users ?? [];
$keyword = $keyword ?? '';
$csrfToken = $_SESSION['csrf_token'] ?? '';
$currentAdminId = (int)($_SESSION['user_id'] ?? 0);

function escapeAdminUserValue($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="<?= escapeAdminUserValue($csrfToken) ?>"
    >
    <meta
    name="current-admin-id"
    content="<?= $currentAdminId ?>"
>

    <title>User Management | InternConnect</title>
</head>

<body>

    <h1>User Management</h1>

    <p>Manage all registered InternConnect accounts.</p>

    <p id="ajax-message" role="status" aria-live="polite"></p>

    <!-- AJAX Search -->
    <form id="user-search-form">

        <input
            type="text"
            id="user-search"
            placeholder="Search by name, email or role..."
            value="<?= escapeAdminUserValue($keyword) ?>"
            maxlength="100"
        >

        <button type="submit">Search</button>

        <button type="button" id="clear-search">
            Clear Search
        </button>

    </form>

    <br>

    <!-- User Management Table -->
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Account Status</th>
                <th>Registration Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="users-table-body">

            <?php if (!empty($users)): ?>

                <?php foreach ($users as $user): ?>

                    <?php
                    $userId = (int)$user['user_id'];
                    $isCurrentAdmin = $userId === $currentAdminId;
                    ?>

                    <tr data-user-id="<?= $userId ?>">

                        <td>
                            <?= escapeAdminUserValue($user['user_id']) ?>
                        </td>

                        <td>
                            <?= escapeAdminUserValue($user['display_name']) ?>
                        </td>

                        <td>
                            <?= escapeAdminUserValue($user['email']) ?>
                        </td>

                        <td>
                            <?= escapeAdminUserValue($user['role']) ?>
                        </td>

                        <td class="user-status">
                            <?= escapeAdminUserValue($user['account_status']) ?>
                        </td>

                        <td>
                            <?= escapeAdminUserValue($user['created_at']) ?>
                        </td>

                        <td>

                            <select
                                class="status-select"
                                aria-label="Account status for user <?= $userId ?>"
                                <?= $isCurrentAdmin ? 'disabled' : '' ?>
                            >

                                <option
                                    value="active"
                                    <?= $user['account_status'] === 'active' ? 'selected' : '' ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="suspended"
                                    <?= $user['account_status'] === 'suspended' ? 'selected' : '' ?>
                                >
                                    Suspended
                                </option>

                                <option
                                    value="pending"
                                    <?= $user['account_status'] === 'pending' ? 'selected' : '' ?>
                                >
                                    Pending
                                </option>

                            </select>

                            <button
                                type="button"
                                class="update-status-button"
                                data-user-id="<?= $userId ?>"
                                <?= $isCurrentAdmin ? 'disabled' : '' ?>
                            >
                                Update
                            </button>

                            <?php if ($isCurrentAdmin): ?>
                                <small>Your account</small>
                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No users found.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <script src="Admin_js/admin-users.js" defer></script>

</body>
</html>