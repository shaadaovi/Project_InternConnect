<?php

require_once __DIR__ . '/../Models/FacultyModel.php';

class FacultyController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new FacultyModel($db);
    }

    public function profile($userId)
    {
        return $this->model->profile($userId);
    }

    public function update($userId)
    {
        $d = [];
        foreach (['fullName', 'contact', 'university', 'expertise'] as $field) {
            $value = $_POST[$field] ?? '';
            $d[$field] = is_string($value) ? trim($value) : '';
        }

        $errors = [];
        if (!preg_match('/^[A-Za-z ]+$/', $d['fullName'])) {
            $errors[] = 'Name should contain only letters.';
        }
        if (!ctype_digit($d['contact'])) {
            $errors[] = 'Contact number should contain only digits.';
        }
        if (empty($d['university'])) {
            $errors[] = 'University name cannot be empty.';
        }

        if (!$errors) {
            $this->model->update($userId, $d);
        }

        return $errors;
    }

    public function register()
    {
        $errors = [];
        $old = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return compact('errors', 'old', 'success');
        }

        $fields = ['fullName', 'facultyId', 'university', 'department', 'designation',
                   'email', 'contact', 'expertise', 'password', 'confirm_password'];

        foreach ($fields as $field) {
            $value = isset($_POST[$field]) && is_string($_POST[$field]) ? $_POST[$field] : '';
            $old[$field] = str_contains($field, 'password') ? $value : trim($value);
        }

        if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
            $errors['form'] = 'Invalid submission. Refresh the page and try again.';
        }

        // Rule 1: letters and spaces only
        if (empty($old['fullName'])) {
            $errors['fullName'] = 'Full name cannot be empty.';
        } elseif (!preg_match('/^[A-Za-z ]+$/', $old['fullName'])) {
            $errors['fullName'] = 'Name should contain only letters.';
        }

        // Rule 2: ID starts with F or E
        if (empty($old['facultyId'])) {
            $errors['facultyId'] = 'Faculty ID cannot be empty.';
        } elseif (!preg_match('/^[FE]/i', $old['facultyId'])) {
            $errors['facultyId'] = 'Faculty ID must start with F or E.';
        } elseif ($this->model->employeeIdExists($old['facultyId'])) {
            $errors['facultyId'] = 'This Faculty ID is already registered.';
        }

        // Rule 3: valid email
        if (empty($old['email'])) {
            $errors['email'] = 'Email cannot be empty.';
        } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->model->emailExists($old['email'])) {
            $errors['email'] = 'This email is already registered.';
        }

        // Rule 4: digits only
        if (!ctype_digit($old['contact'])) {
            $errors['contact'] = 'Contact number should contain only digits.';
        }

        // Rule 5: passwords match
        if (strlen($old['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        } elseif (strcmp($old['password'], $old['confirm_password']) !== 0) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        if (empty($old['university'])) {
            $errors['university'] = 'University name cannot be empty.';
        }
        if (!in_array($old['department'], ['CSE', 'EEE', 'BBA', 'English', 'Other'], true)) {
            $errors['department'] = 'Please select your department.';
        }
        if (!in_array($old['designation'], ['Lecturer', 'Senior Lecturer', 'Assistant Professor',
                'Associate Professor', 'Professor', 'Academic Advisor'], true)) {
            $errors['designation'] = 'Please select your designation.';
        }

        if (!$errors) {
            if ($this->model->create($old)) {
                $success = 'Registration successful. You can now log in.';
                $old = [];
            } else {
                $errors['form'] = 'Registration failed. Please try again.';
            }
        }

        return compact('errors', 'old', 'success');
    }

    public function searchStudents($keyword)
    {
        return $this->model->searchStudents($keyword);
    }

    public function student($studentId)
    {
        return $this->model->student($studentId);
    }

    public function applications($studentId)
    {
        return $this->model->applications($studentId);
    }

    public function notes($facultyId)
    {
        return $this->model->notes($facultyId);
    }

    private function noteError($note)
    {
        if (empty($note)) {
            return 'Note cannot be empty.';
        }
        if (strlen($note) < 5 || strlen($note) > 500) {
            return 'Note must be 5 to 500 characters.';
        }
        return '';
    }

    public function addNote($facultyId, $studentId)
    {
        $note = trim((string) ($_POST['note'] ?? ''));
        $error = $this->noteError($note);

        if (!$error) {
            $this->model->addNote($facultyId, $studentId, $note);
        }
        return $error;
    }

    public function changeNote($facultyId)
    {
        $noteId = filter_var($_POST['note_id'] ?? '', FILTER_VALIDATE_INT);
        if (!$noteId) {
            return 'Invalid note.';
        }

        if (($_POST['action'] ?? '') === 'delete') {
            $this->model->deleteNote($facultyId, $noteId);
            return '';
        }

        $note = trim((string) ($_POST['note'] ?? ''));
        $error = $this->noteError($note);

        if (!$error) {
            $this->model->updateNote($facultyId, $noteId, $note);
        }
        return $error;
    }
}
