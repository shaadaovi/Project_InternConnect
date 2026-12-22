<?php $title = 'Students'; require __DIR__ . '/header.php'; ?>
<h1>Students</h1>

<label for="search">Search by name, student ID or program</label>
<input type="search" id="search" value="<?= e($lastSearch) ?>">
<p id="search-status" role="status"></p>
<ul id="results"></ul>

<?php if ($student) { ?>
    <section>
        <h2><?= e($student['first_name'] . ' ' . $student['last_name']) ?></h2>
        <p><?= e($student['university_student_id']) ?>, <?= e($student['program']) ?></p>
        <p>Skills: <?= e($student['skills'] ?: 'Not added') ?></p>

        <h3>Applications</h3>
        <?php if (!$applications) { ?>
            <p>This student has not applied to any internship yet.</p>
        <?php } else { ?>
            <div class="scroll"><table>
                <tr><th>Internship</th><th>Company</th><th>Status</th><th>Applied</th></tr>
                <?php foreach ($applications as $a) { ?>
                    <tr>
                        <td><?= e($a['title']) ?></td>
                        <td><?= e($a['company_name']) ?></td>
                        <td><?= e(str_replace('_', ' ', $a['status'])) ?></td>
                        <td><?= e(date('d M Y', strtotime($a['applied_at']))) ?></td>
                    </tr>
                <?php } ?>
            </table></div>
        <?php } ?>

        <h3>Add an advising note</h3>
        <?php if ($error) { ?><p class="error"><?= e($error) ?></p><?php } ?>
        <form method="post" class="note-form">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <textarea name="note" aria-label="Note"><?= e($_POST['note'] ?? '') ?></textarea>
            <button>Add note</button>
        </form>
    </section>
<?php } ?>
<?php require __DIR__ . '/footer.php'; ?>
