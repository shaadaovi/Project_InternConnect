<?php $title = 'Internships'; require __DIR__ . '/header.php'; ?>
    <h1><?= $editId ? 'Edit internship' : 'Post an internship' ?></h1>
    <?php foreach ($errors as $error): ?><p class="error"><?= e($error) ?></p><?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <?php foreach (['title' => 'Title', 'location' => 'Location', 'internship_type' => 'Type (full-time, part-time, remote)',
            'duration' => 'Duration', 'stipend' => 'Stipend', 'deadline' => 'Application deadline'] as $key => $label): ?>
            <label><?= $label ?>
                <input type="<?= $key === 'deadline' ? 'date' : 'text' ?>" name="<?= $key ?>" value="<?= e($form[$key] ?? '') ?>">
            </label>
        <?php endforeach; ?>
        <label>Description <textarea name="description"><?= e($form['description'] ?? '') ?></textarea></label>
        <label>Requirements <textarea name="requirements"><?= e($form['requirements'] ?? '') ?></textarea></label>
        <button type="submit"><?= $editId ? 'Save changes' : 'Post internship' ?></button>
        <?php if ($editId): ?><a href="company-internships.php">Cancel</a><?php endif; ?>
    </form>

    <section class="scroll">
        <h2>Your posts</h2>
        <?php if (!$items): ?><p>No internships posted yet.</p><?php else: ?>
        <table>
            <tr><th>Title</th><th>Deadline</th><th>Status</th><th>Actions</th></tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item['title']) ?></td>
                <td><?= e($item['application_deadline']) ?></td>
                <td><?= e($item['status']) ?></td>
                <td>
                    <a href="company-internships.php?edit=<?= (int) $item['internship_id'] ?>">Edit</a>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <button class="danger" name="delete" value="<?= (int) $item['internship_id'] ?>">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </section>
    </main>
</body>
</html>
