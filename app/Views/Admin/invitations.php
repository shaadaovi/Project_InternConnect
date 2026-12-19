<?php
$invitations = $invitations ?? [];
$generatedCode = $generatedCode ?? '';
$message = $message ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Invitations | InternConnect</title>
</head>
<body>

    <h1>Admin Invitation Management</h1>

    <p>Generate and manage administrator invitations.</p>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($generatedCode !== ''): ?>
        <h3>New Invitation Code</h3>

        <p>
            <strong><?= htmlspecialchars($generatedCode) ?></strong>
        </p>

        <p>Copy and share this code securely. It will not be displayed again.</p>
    <?php endif; ?>

    <h2>Generate New Invitation</h2>

    <form method="POST" action="admin-invitations.php">
        <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>

        <label>Administrator Role:</label><br>

        <select name="admin_role" required>
            <option value="">Select Role</option>
            <option value="verification-officer">Verification Officer</option>
            <option value="internship-moderator">Internship Moderator</option>
            <option value="support-officer">Support Officer</option>
            <option value="content-manager">Content Manager</option>
            <option value="finance-officer">Finance Officer</option>
        </select>

        <br><br>

        <label>Expiration (Days):</label><br>

        <input
            type="number"
            name="expiration_days"
            min="1"
            max="30"
            value="7"
            required
        >

        <br><br>

        <button type="submit" name="create_invitation">
            Generate Invitation
        </button>

    </form>

    <hr>

    <h2>Previous Invitations</h2>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Administrator Role</th>
                <th>Created By</th>
                <th>Created At</th>
                <th>Expires At</th>
                <th>Used At</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($invitations)): ?>

                <?php foreach ($invitations as $invitation): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars((string)$invitation['invitation_id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($invitation['admin_role']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($invitation['created_by_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($invitation['created_at']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($invitation['expires_at']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($invitation['used_at'] ?? 'Not used') ?>
                        </td>

                        <td>
                            <?php
                            if ($invitation['used_at'] !== null) {
                                echo 'Used';
                            } elseif (strtotime($invitation['expires_at']) < time()) {
                                echo 'Expired';
                            } else {
                                echo 'Active';
                            }
                            ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No invitations found.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>
</html>