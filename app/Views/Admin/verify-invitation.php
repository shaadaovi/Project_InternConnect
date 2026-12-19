<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Admin Invitation | InternConnect</title>
</head>
<body>

    <h1>Admin Invitation Verification</h1>

    <form method="POST">
        <label for="invitation_code">Enter Invitation Code:</label>
        <input
            type="text"
            id="invitation_code"
            name="invitation_code"
            required
        >

        <button type="submit">Verify Invitation</button>
    </form>

    <?php if (isset($verificationMessage)): ?>
        <p>
            <?php echo htmlspecialchars($verificationMessage); ?>
        </p>
    <?php endif; ?>

</body>
</html>