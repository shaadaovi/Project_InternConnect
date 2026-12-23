<h1>Internships</h1>

<form method="get" class="search-bar" id="searchForm">
    <input type="text" name="q" id="searchBox" placeholder="Search by title, company or location"
           value="<?= e($keyword) ?>">
    <select name="type" id="typeSelect">
        <option value="">All types</option>
        <?php foreach ($types as $t): ?>
            <option value="<?= e($t) ?>" <?= $type === $t ? 'selected' : '' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Search</button>
</form>

<?php if (!empty($usedSavedSearch)): ?>
    <p class="muted">Showing your last saved search. <a href="student-internships.php?clear=1">Clear saved search</a></p>
<?php endif; ?>

<div id="internshipList" data-csrf="<?= e($_SESSION['csrf_token']) ?>">
<?php if (empty($internships)): ?>
    <p class="muted">No internships found.</p>
<?php endif; ?>

<?php foreach ($internships as $item): ?>
    <section class="panel">
        <h2><?= e($item['title']) ?></h2>
        <p class="muted"><?= e($item['company_name']) ?> &middot; <?= e($item['location']) ?>
            &middot; <?= e($item['internship_type']) ?> &middot; <?= e($item['duration']) ?></p>
        <p><?= nl2br(e($item['description'])) ?></p>
        <?php if (!empty($item['requirements'])): ?>
            <p><strong>Requirements:</strong> <?= e($item['requirements']) ?></p>
        <?php endif; ?>
        <p><strong>Stipend:</strong> <?= e($item['stipend'] ?: 'Not specified') ?>
           &middot; <strong>Deadline:</strong> <?= e($item['application_deadline'] ?: 'Open') ?></p>

        <?php if ($item['already_applied'] > 0): ?>
            <span class="badge">Already applied</span>
        <?php else: ?>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="internship_id" value="<?= (int) $item['internship_id'] ?>">
                <label>Cover letter (optional)
                    <textarea name="cover-letter" rows="2" maxlength="2000"></textarea>
                </label>
                <button type="submit" class="btn">Apply</button>
            </form>
        <?php endif; ?>
    </section>
<?php endforeach; ?>
</div>

<script src="Student_js/student-internships.js"></script>