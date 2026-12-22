<?php $title = 'Dashboard'; require __DIR__ . '/header.php'; ?>
    <h1>Welcome, <?= htmlspecialchars($profile['full_name']) ?></h1>
    <p><?= htmlspecialchars($lastVisit ? "Last visit: $lastVisit" : "This is your first visit.") ?></p>

    <ul>
        <li>Email: <?= htmlspecialchars($profile['email']) ?></li>
        <li>Faculty ID: <?= htmlspecialchars($profile['employee_id'] ?? '') ?></li>
        <li>University: <?= htmlspecialchars($profile['university'] ?? '') ?></li>
        <li>Department: <?= htmlspecialchars($profile['department'] ?? '') ?></li>
        <li>Designation: <?= htmlspecialchars($profile['designation'] ?? '') ?></li>
    </ul>
<?php require __DIR__ . '/footer.php'; ?>
