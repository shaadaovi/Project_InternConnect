<?php $title = 'Profile'; require __DIR__ . '/header.php'; ?>
    <h1>Company profile</h1>
    <?php foreach ($errors as $error): ?><p class="error"><?= e($error) ?></p><?php endforeach; ?>
    <p class="success"><?= e($success) ?></p>
    <form method="post" action="company-profile.php">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <?php foreach (['company_name' => 'Company name', 'website' => 'Website', 'address' => 'Address',
            'description' => 'About', 'recruiter_name' => 'Contact name',
            'designation' => 'Designation', 'phone' => 'Phone'] as $key => $label): ?>
            <label><?= $label ?>
                <input name="<?= $key ?>" value="<?= e($profile[$key === 'phone' ? 'contact_number' : $key]) ?>">
            </label>
        <?php endforeach; ?>
        <button type="submit">Update profile</button>
    </form>
    </main>
</body>
</html>
