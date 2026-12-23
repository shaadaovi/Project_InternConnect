<?php
include "header.php";
require "../config/db.php";
require "../Company_model/Internship.php";
$rows = getApplicants($conn, $_SESSION["company_id"]);
?>
<h1>Applicants</h1>
<?php if (!$rows): ?><p>No applications yet.</p><?php else: ?>
<table><tr><th>Student</th><th>Email</th><th>Internship</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?>
<tr data-id="<?= $r["id"] ?>"><td><?= e($r["student_name"]) ?></td><td><?= e($r["student_email"]) ?></td><td><?= e($r["title"]) ?></td><td class="status"><?= e($r["status"]) ?></td>
<td><button data-status="Accepted">Accept</button> <button data-status="Rejected">Reject</button></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</main></body></html>
