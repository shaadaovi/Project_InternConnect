<?php

$internships = $internships ?? [];
$csrfToken = $_SESSION['csrf_token'] ?? '';

function escapeInternshipValue($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="<?= escapeInternshipValue($csrfToken) ?>"
    >

    <title>Internship Management | InternConnect</title>

</head>

<body>

    <h1>Internship Management</h1>

    <p>Review, approve, and manage internship posts.</p>

    <p id="internship-message" role="status" aria-live="polite"></p>

    <table border="1" cellpadding="10">

        <thead>

            <tr>
                <th>Internship ID</th>
                <th>Internship Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Type</th>
                <th>Duration</th>
                <th>Stipend</th>
                <th>Application Deadline</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody id="internships-table-body">

            <?php if (!empty($internships)): ?>

                <?php foreach ($internships as $internship): ?>

                    <tr data-internship-id="<?= (int)$internship['internship_id'] ?>">

                        <td>
                            <?= escapeInternshipValue($internship['internship_id']) ?>
                        </td>

                        <td>
                            <?= escapeInternshipValue($internship['title']) ?>
                        </td>

                        <td>
                            <?= escapeInternshipValue($internship['company_name']) ?>
                        </td>

                        <td>
                            <?= escapeInternshipValue($internship['location'] ?? '') ?>
                        </td>

                        <td>
                            <?= escapeInternshipValue($internship['internship_type'] ?? '') ?>
                        </td>

                        <td>
                            <?= escapeInternshipValue($internship['duration'] ?? '') ?>
                        </td>

                        <td>
                            <?= escapeInternshipValue($internship['stipend'] ?? '') ?>
                        </td>

                        <td>
                            <?= escapeInternshipValue($internship['application_deadline'] ?? '') ?>
                        </td>

                        <td class="internship-status">
                            <?= escapeInternshipValue($internship['status']) ?>
                        </td>

                        <td class="internship-action">

                            <?php if ($internship['status'] === 'pending'): ?>

                                <button
                                    type="button"
                                    class="review-internship-button"
                                    data-internship-id="<?= (int)$internship['internship_id'] ?>"
                                    data-status="approved"
                                >
                                    Approve
                                </button>

                                <button
                                    type="button"
                                    class="review-internship-button"
                                    data-internship-id="<?= (int)$internship['internship_id'] ?>"
                                    data-status="rejected"
                                >
                                    Reject
                                </button>

                            <?php else: ?>

                                No action available

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="10">No internship posts found.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <script src="Admin_js/admin-internships.js" defer></script>

</body>

</html>