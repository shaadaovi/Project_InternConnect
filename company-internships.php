<?php
require_once __DIR__ . '/app/company-bootstrap.php';

$companyId = $profile['company_id'];
$items = $controller->internships($companyId);
$errors = [];
$form = [];
$editId = (int) ($_GET['edit'] ?? 0);

// Only this company's own post can be edited
foreach ($items as $item) {
    if ($item['internship_id'] == $editId) {
        $form = $item;
        $form['deadline'] = $item['application_deadline'];
    }
}
if (!$form) $editId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        die('Invalid form submission.');
    }
    if (isset($_POST['delete'])) {
        $controller->deleteInternship($companyId, (int) $_POST['delete']);
    } else {
        [$errors, $form] = $controller->saveInternship($companyId, $editId);
    }
    if (!$errors) {
        header('Location: company-internships.php');
        exit;
    }
}

require_once __DIR__ . '/app/Views/Company/internships.php';
