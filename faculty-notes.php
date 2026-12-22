<?php

require_once __DIR__ . '/app/faculty-bootstrap.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $error = $controller->changeNote($profile['faculty_id']);

    if (!$error) {
        $done = ($_POST['action'] ?? '') === 'delete' ? 'deleted' : 'saved';
        header("Location: faculty-notes.php?done=$done");
        exit;
    }
}

$notes = $controller->notes($profile['faculty_id']);
$messages = ['added' => 'Note added.', 'saved' => 'Note saved.', 'deleted' => 'Note deleted.'];
$message = $messages[$_GET['done'] ?? ''] ?? '';

require_once __DIR__ . '/app/Views/Faculty/notes.php';
