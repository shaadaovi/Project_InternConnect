<?php $title = 'Profile'; require __DIR__ . '/header.php'; ?>
    <h1>My Profile</h1>

    <?php if (isset($_GET['saved'])) { ?><p>Profile updated.</p><?php } ?>
    <?php foreach ($errors as $error) { ?><p><?= htmlspecialchars($error) ?></p><?php } ?>

    <form method="post" action="faculty-profile.php">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <p><label>Full name<br>
            <input name="fullName" value="<?= htmlspecialchars($profile['full_name']) ?>"></label></p>
        <p><label>Contact number<br>
            <input name="contact" value="<?= htmlspecialchars($profile['contact_number'] ?? '') ?>"></label></p>
        <p><label>University<br>
            <input name="university" value="<?= htmlspecialchars($profile['university'] ?? '') ?>"></label></p>
        <p><label>Expertise<br>
            <textarea name="expertise"><?= htmlspecialchars($profile['faculty_expertise'] ?? '') ?></textarea></label></p>

        <button type="submit">Save changes</button>
    </form>
<?php require __DIR__ . '/footer.php'; ?>
