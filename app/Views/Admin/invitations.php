<?php
$invitations = $invitations ?? [];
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

    <title>Admin Invitations | InternConnect</title>
</head>
<body>

    <h1>Admin Invitation Management</h1>

    <p>Generate and manage administrator invitations.</p>

    <section id="new-invitation-section" hidden>
        <h2>New Invitation Code</h2>

        <p>
            <strong id="generated-invitation-code"></strong>
        </p>

        <button type="button" id="copy-invitation-code">
            Copy Invitation Code
        </button>

        <p>Share this code securely. It will not be displayed again after leaving this page.</p>
    </section>

    <p id="invitation-feedback" role="status"></p>

    <h2>Generate New Invitation</h2>

    <form id="invitation-form">

        <label for="admin-role">Administrator Role:</label><br>

        <select name="admin_role" id="admin-role" required>
            <option value="">Select Role</option>
            <option value="verification-officer">Verification Officer</option>
            <option value="internship-moderator">Internship Moderator</option>
            <option value="support-officer">Support Officer</option>
            <option value="content-manager">Content Manager</option>
            <option value="finance-officer">Finance Officer</option>
        </select>

        <br><br>

        <label for="expiration-days">Expiration (Days):</label><br>

        <input
            type="number"
            name="expiration_days"
            id="expiration-days"
            min="1"
            max="30"
            value="7"
            required
        >

        <br><br>

        <button type="submit" id="generate-invitation-button">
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

        <tbody id="invitation-table-body">

            <?php if (!empty($invitations)): ?>

                <?php foreach ($invitations as $invitation): ?>

                    <tr>
                        <td><?= htmlspecialchars((string) $invitation['invitation_id']) ?></td>

                        <td><?= htmlspecialchars($invitation['admin_role']) ?></td>

                        <td><?= htmlspecialchars($invitation['created_by_name']) ?></td>

                        <td><?= htmlspecialchars($invitation['created_at']) ?></td>

                        <td><?= htmlspecialchars($invitation['expires_at']) ?></td>

                        <td><?= htmlspecialchars($invitation['used_at'] ?? 'Not used') ?></td>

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

    <script src="Admin_js/admin-invitations.js"></script>

</body>
</html>