<?php

require_once __DIR__ . '/../Models/CompanyModel.php';

class CompanyController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new CompanyModel($db);
    }

    public function register()
    {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return compact('errors', 'old');
        }

        $fields = ['company_name', 'industry', 'website', 'company_size', 'address',
                   'description', 'recruiter_name', 'designation', 'email', 'phone',
                   'password', 'confirm_password', 'csrf_token'];
        foreach ($fields as $f) {
            $value = $_POST[$f] ?? '';
            $old[$f] = is_string($value) ? $value : '';
            if ($f !== 'password' && $f !== 'confirm_password') {
                $old[$f] = trim($old[$f]);
            }
        }

        if (!hash_equals($_SESSION['csrf_token'], $old['csrf_token'])) {
            $errors[] = 'Invalid form submission. Please try again.';
            return compact('errors', 'old');
        }

        if ($old['company_name'] === '') $errors[] = 'Company name cannot be empty.';
        if ($old['designation'] === '') $errors[] = 'Designation cannot be empty.';
        if (!in_array($old['industry'], ['Information Technology', 'Software Development', 'Finance',
                'Education', 'Healthcare', 'Marketing', 'Manufacturing', 'Other'], true))
            $errors[] = 'Select a valid industry.';
        if (!in_array($old['company_size'], ['1-10', '11-50', '51-200', '201-500', '500+'], true))
            $errors[] = 'Select a valid company size.';
        if ($old['website'] !== '' && !str_starts_with(strtolower($old['website']), 'https://www.'))
            $errors[] = 'Website must start with https://www.';
        if (!preg_match('/\b\d{4}\b/', $old['address']))
            $errors[] = 'Address must include a 4-digit postal code.';
        if (!preg_match('/^[A-Za-z ]+$/', $old['recruiter_name']))
            $errors[] = 'Contact name should contain only letters.';
        if (!ctype_digit($old['phone']) || strlen($old['phone']) > 25)
            $errors[] = 'Contact number should contain only digits.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))
            $errors[] = 'Enter a valid email address.';
        elseif ($this->model->emailExists($old['email']))
            $errors[] = 'This email is already registered.';
        if (strlen($old['password']) < 8)
            $errors[] = 'Password must be at least 8 characters.';
        if ($old['password'] !== $old['confirm_password'])
            $errors[] = 'Passwords do not match.';

        if (!$errors) {
            if ($this->model->create($old)) {
                $_SESSION['company_registered'] = true;
                header('Location: company-register.php');
                exit;
            }
            $errors[] = 'Registration failed. Check that the database is set up.';
        }

        return compact('errors', 'old');
    }

    public function profile($userId)
    {
        return $this->model->profile($userId);
    }

    public function update($userId)
    {
        $d = [];
        foreach (['company_name', 'website', 'address', 'description',
                  'recruiter_name', 'designation', 'phone'] as $f) {
            $d[$f] = is_string($_POST[$f] ?? null) ? trim($_POST[$f]) : '';
        }

        $errors = [];
        if ($d['company_name'] === '' || $d['designation'] === '')
            $errors[] = 'Company name and designation are required.';
        if ($d['website'] !== '' && !str_starts_with(strtolower($d['website']), 'https://www.'))
            $errors[] = 'Website must start with https://www.';
        if (!preg_match('/\b\d{4}\b/', $d['address']))
            $errors[] = 'Address must include a 4-digit postal code.';
        if (!preg_match('/^[A-Za-z ]+$/', $d['recruiter_name']))
            $errors[] = 'Contact name should contain only letters.';
        if (!ctype_digit($d['phone']) || strlen($d['phone']) > 25)
            $errors[] = 'Contact number should contain only digits.';

        if (!$errors) {
            $this->model->update($userId, $d);
        }
        return $errors;
    }

    public function internships($companyId)
    {
        return $this->model->internships($companyId);
    }

    public function deleteInternship($companyId, $id)
    {
        return $this->model->deleteInternship($companyId, $id);
    }

    public function saveInternship($companyId, $id)
    {
        $d = [];
        foreach (['title', 'location', 'internship_type', 'duration', 'stipend',
                  'deadline', 'description', 'requirements'] as $f) {
            $d[$f] = is_string($_POST[$f] ?? null) ? trim($_POST[$f]) : '';
        }

        $errors = [];
        if (strlen($d['title']) < 3) $errors[] = 'Title must be at least 3 characters.';
        if ($d['location'] === '') $errors[] = 'Location cannot be empty.';
        if ($d['description'] === '') $errors[] = 'Description cannot be empty.';
        $date = DateTime::createFromFormat('Y-m-d', $d['deadline']);
        if (!$date || $date->format('Y-m-d') !== $d['deadline'] || $d['deadline'] < date('Y-m-d'))
            $errors[] = 'Choose a deadline, today or later.';

        if (!$errors) {
            $this->model->saveInternship($companyId, $id, $d);
        }
        return [$errors, $d];
    }

    public function stats($companyId)
    {
        return $this->model->stats($companyId);
    }
}
