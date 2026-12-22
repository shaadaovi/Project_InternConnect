<?php

$users = $users ?? [];
$keyword = $keyword ?? '';
$message = $message ?? '';

$csrfToken = $_SESSION['csrf_token'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Management | InternConnect</title>
</head>

<body>

    <h1>User Management</h1>

    <p>Manage all registered InternConnect accounts.</p>

    <?php if ($message !== ''): ?>
        <p>
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>


    <!-- Search Form -->
    <form method="GET" action="admin-users.php">

        <input
            type="text"
            name="search"
            placeholder="Search by name, email or role..."
            value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">Search</button>

        <a href="admin-users.php">Clear Search</a>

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


        <tbody>

            <?php if (!empty($users)): ?>

                <?php foreach ($users as $user): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars((string)$user['user_id'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['display_name'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['account_status'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>

                            <form method="POST" action="admin-users.php">

                                <!-- CSRF Protection -->
                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <input
                                    type="hidden"
                                    name="user_id"
                                    value="<?= htmlspecialchars((string)$user['user_id'], ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <select name="status" required>

                                    <option value="active"
                                        <?= $user['account_status'] === 'active' ? 'selected' : '' ?>>
                                        Active
                                    </option>

                                    <option value="suspended"
                                        <?= $user['account_status'] === 'suspended' ? 'selected' : '' ?>>
                                        Suspended
                                    </option>

                                    <option value="pending"
                                        <?= $user['account_status'] === 'pending' ? 'selected' : '' ?>>
                                        Pending
                                    </option>

                                </select>

                                <button type="submit" name="update_status">
                                    Update
                                </button>

                            </form>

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

</body>

</html>
