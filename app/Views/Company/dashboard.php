<?php $title = 'Dashboard'; require __DIR__ . '/header.php'; ?>
    <div class="hero">
        <h1>Welcome, <?= e($profile['company_name']) ?></h1>
        <p><?= e($profile['industry']) ?> · <?= e($profile['company_size']) ?> employees</p>
        <a class="btn" href="company-internships.php">+ Post internship</a>
        <a class="btn light" href="company-profile.php">Edit profile</a>
    </div>

    <div class="cards">
        <?php foreach (['total' => 'Total posts', 'approved' => 'Approved', 'pending' => 'Pending approval',
            'applicants' => 'Applicants'] as $key => $label): ?>
            <div class="stat"><b><?= (int) $stats[$key] ?></b><?= $label ?></div>
        <?php endforeach; ?>
    </div>

    <section class="scroll">
        <h2>Recent posts</h2>
        <?php if (!$recent): ?><p>Nothing posted yet. Post your first internship to see it here.</p><?php else: ?>
        <table>
            <tr><th>Title</th><th>Location</th><th>Deadline</th><th>Status</th></tr>
            <?php foreach ($recent as $item): ?>
            <tr>
                <td><?= e($item['title']) ?></td>
                <td><?= e($item['location']) ?></td>
                <td><?= e($item['application_deadline']) ?></td>
                <td><span class="badge <?= e($item['status']) ?>"><?= e(ucfirst($item['status'])) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>Contact details</h2>
        <p><?= e($profile['recruiter_name']) ?>, <?= e($profile['designation']) ?><br>
        <?= e($profile['email']) ?> · <?= e($profile['contact_number']) ?><br>
        <?= e($profile['address']) ?><br>
        <?= e($profile['website']) ?></p>
    </section>
    </main>
</body>
</html>
