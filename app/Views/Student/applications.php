<h1>My Applications</h1>

<?php if (empty($applications)): ?>
    <p class="muted">You have not applied for any internship yet. <a href="student-internships.php">Browse internships</a></p>
<?php else: ?>
<section class="panel">
    <table>
        <thead>
            <tr><th>Internship</th><th>Company</th><th>Applied</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($applications as $app): ?>
            <tr>
                <td><?= e($app['title']) ?><br><span class="muted"><?= e($app['location']) ?></span></td>
                <td><?= e($app['company_name']) ?></td>
                <td><?= e(date('d M Y', strtotime($app['applied_at']))) ?></td>
                <td><span class="badge"><?= e(ucwords(str_replace('_', ' ', $app['status']))) ?></span></td>
                <td>
                <?php if ($app['status'] === 'submitted'): ?>
                    <form method="post" onsubmit="return confirm('Withdraw this application?');">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="application_id" value="<?= (int) $app['application_id'] ?>">
                        <button type="submit" class="btn btn-danger">Withdraw</button>
                    </form>
                <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php endif; ?><h1>My Applications</h1>

<?php if (empty($applications)): ?>
    <p class="muted">You have not applied for any internship yet. <a href="student-internships.php">Browse internships</a></p>
<?php else: ?>
<section class="panel">
    <table>
        <thead>
            <tr><th>Internship</th><th>Company</th><th>Applied</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($applications as $app): ?>
            <tr>
                <td><?= e($app['title']) ?><br><span class="muted"><?= e($app['location']) ?></span></td>
                <td><?= e($app['company_name']) ?></td>
                <td><?= e(date('d M Y', strtotime($app['applied_at']))) ?></td>
                <td><span class="badge"><?= e(ucwords(str_replace('_', ' ', $app['status']))) ?></span></td>
                <td>
                <?php if ($app['status'] === 'submitted'): ?>
                    <form method="post" onsubmit="return confirm('Withdraw this application?');">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="application_id" value="<?= (int) $app['application_id'] ?>">
                        <button type="submit" class="btn btn-danger">Withdraw</button>
                    </form>
                <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php endif; ?><h1>My Applications</h1>

<?php if (empty($applications)): ?>
    <p class="muted">You have not applied for any internship yet. <a href="student-internships.php">Browse internships</a></p>
<?php else: ?>
<section class="panel">
    <table>
        <thead>
            <tr><th>Internship</th><th>Company</th><th>Applied</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($applications as $app): ?>
            <tr>
                <td><?= e($app['title']) ?><br><span class="muted"><?= e($app['location']) ?></span></td>
                <td><?= e($app['company_name']) ?></td>
                <td><?= e(date('d M Y', strtotime($app['applied_at']))) ?></td>
                <td><span class="badge"><?= e(ucwords(str_replace('_', ' ', $app['status']))) ?></span></td>
                <td>
                <?php if ($app['status'] === 'submitted'): ?>
                    <form method="post" onsubmit="return confirm('Withdraw this application?');">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="application_id" value="<?= (int) $app['application_id'] ?>">
                        <button type="submit" class="btn btn-danger">Withdraw</button>
                    </form>
                <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php endif; ?>