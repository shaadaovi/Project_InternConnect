<?php $title = 'Notes'; require __DIR__ . '/header.php'; ?>
<h1>My advising notes</h1>

<?php if ($message) { ?><p class="success"><?= e($message) ?></p><?php } ?>
<?php if ($error) { ?><p class="error"><?= e($error) ?></p><?php } ?>
<?php if (!$notes) { ?>
    <p>No notes yet. <a href="faculty-students.php">Find a student</a> to add one.</p>
<?php } ?>

<?php foreach ($notes as $n) { ?>
    <section>
        <h2><?= e($n['first_name'] . ' ' . $n['last_name']) ?></h2>
        <p><?= e($n['university_student_id']) ?>, updated <?= e(date('d M Y', strtotime($n['updated_at']))) ?></p>
        <form method="post" class="note-form">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="note_id" value="<?= e($n['note_id']) ?>">
            <textarea name="note" aria-label="Note"><?= e($n['note']) ?></textarea>
            <button name="action" value="update">Save note</button>
            <button name="action" value="delete" class="danger">Delete note</button>
        </form>
    </section>
<?php } ?>
<?php require __DIR__ . '/footer.php'; ?>
