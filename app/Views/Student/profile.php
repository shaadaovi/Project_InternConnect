<?php
$sel = function ($field, $value) use ($old) {
    return (($old[$field] ?? '') === $value) ? 'selected' : '';
};
$csrf = e($_SESSION['csrf_token']);
?>
<h1>My Profile</h1>
<p class="muted">Username, university email and student ID cannot be changed.</p>

<section class="panel">
    <h2>Edit Profile</h2>
    <?php fieldError($profileErrors, 'form'); ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="update_profile">

        <div class="grid">
            <label>First name
                <input type="text" name="first-name" value="<?= e($old['first-name'] ?? '') ?>">
                <?php fieldError($profileErrors, 'first-name'); ?>
            </label>
            <label>Last name
                <input type="text" name="last-name" value="<?= e($old['last-name'] ?? '') ?>">
                <?php fieldError($profileErrors, 'last-name'); ?>
            </label>
            <label>Personal email
                <input type="email" name="personal-email" value="<?= e($old['personal-email'] ?? '') ?>">
                <?php fieldError($profileErrors, 'personal-email'); ?>
            </label>
            <label>Phone
                <input type="text" name="contact-number" value="<?= e($old['contact-number'] ?? '') ?>">
                <?php fieldError($profileErrors, 'contact-number'); ?>
            </label>
            <label>Program
                <select name="program">
                    <?php foreach ($programs as $p): ?>
                        <option value="<?= e($p) ?>" <?= $sel('program', $p) ?>><?= e(strtoupper($p)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php fieldError($profileErrors, 'program'); ?>
            </label>
            <label>Study year
                <select name="study-year">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= e($y) ?>" <?= $sel('study-year', $y) ?>><?= e(ucwords(str_replace('-', ' ', $y))) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php fieldError($profileErrors, 'study-year'); ?>
            </label>
            <label>Graduation year
                <select name="graduation-year">
                    <?php foreach ($gradYears as $g): ?>
                        <option value="<?= e($g) ?>" <?= $sel('graduation-year', $g) ?>><?= e($g) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php fieldError($profileErrors, 'graduation-year'); ?>
            </label>
            <label>City
                <input type="text" name="city" value="<?= e($old['city'] ?? '') ?>">
                <?php fieldError($profileErrors, 'city'); ?>
            </label>
            <label>Country
                <input type="text" name="country" value="<?= e($old['country'] ?? '') ?>">
                <?php fieldError($profileErrors, 'country'); ?>
            </label>
        </div>

        <label>Current address
            <textarea name="current-address" rows="2"><?= e($old['current-address'] ?? '') ?></textarea>
            <?php fieldError($profileErrors, 'current-address'); ?>
        </label>
        <label>Skills
            <textarea name="skills" rows="3"><?= e($old['skills'] ?? '') ?></textarea>
            <?php fieldError($profileErrors, 'skills'); ?>
        </label>

        <button type="submit" class="btn">Save Changes</button>
    </form>
</section>

<section class="panel">
    <h2>Change Password</h2>
    <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="change_password">

        <label>Current password
            <input type="password" name="current-password">
            <?php fieldError($passwordErrors, 'current-password'); ?>
        </label>
        <label>New password
            <input type="password" name="new-password">
            <?php fieldError($passwordErrors, 'new-password'); ?>
        </label>
        <label>Confirm new password
            <input type="password" name="confirm-new-password">
            <?php fieldError($passwordErrors, 'confirm-new-password'); ?>
        </label>

        <button type="submit" class="btn">Change Password</button>
    </form>
</section>

<section class="panel danger">
    <h2>Delete Account</h2>
    <p class="muted">This permanently deletes your account and all your applications.</p>
    <form method="post" onsubmit="return confirm('Delete your account permanently?');">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="delete_account">
        <label>Enter your password to confirm
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn btn-danger">Delete My Account</button>
    </form>
</section>