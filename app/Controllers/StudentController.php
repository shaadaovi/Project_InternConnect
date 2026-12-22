<?php

/*
 * StudentController
 * Step 1: server-side (PHP) validation for student registration.
 * Step 2 will add StudentModel and save the student into the database.
 */

require_once __DIR__ . '/../Models/StudentModel.php';

class StudentController
{
    private $studentModel;

    public function __construct($db)
    {
        $this->studentModel = new StudentModel($db);
    }

    private $programs = [
        'bba', 'cse', 'eee', 'coe', 'ipe', 'architecture', 'pharmacy',
        'data-science', 'cyber-security', 'english', 'law',
        'economics', 'journalism'
    ];

    private $studyYears = [
        'first-year', 'second-year', 'third-year', 'fourth-year'
    ];

    private $graduationYears = ['2026', '2027', '2028', '2029', '2030'];

    // Read one POST value safely (isset + trim)
    private function input($name)
    {
        return isset($_POST[$name]) ? trim($_POST[$name]) : '';
    }

    /*
     * Validates the registration form.
     * Returns an array: field name => error message (empty array = valid).
     */
    public function validateRegistration()
    {
        $errors = [];

        $firstName  = $this->input('first-name');
        $lastName   = $this->input('last-name');
        $username   = $this->input('username');
        $uniEmail   = $this->input('university-email');
        $persEmail  = $this->input('personal-email');
        $studentId  = $this->input('student-id');
        $program    = $this->input('program');
        $studyYear  = $this->input('study-year');
        $gradYear   = $this->input('graduation-year');
        $phone      = $this->input('contact-number');
        $address    = $this->input('current-address');
        $city       = $this->input('city');
        $country    = $this->input('country');
        $skills     = $this->input('skills');
        $password   = isset($_POST['password']) ? $_POST['password'] : '';
        $confirm    = isset($_POST['confirm-password']) ? $_POST['confirm-password'] : '';

        // First name / last name: not empty, letters and spaces only
        if (empty($firstName)) {
            $errors['first-name'] = 'First Name cannot be empty.';
        } elseif (!preg_match('/^[A-Za-z ]+$/', $firstName)) {
            $errors['first-name'] = 'First Name should contain only letters.';
        }

        if (empty($lastName)) {
            $errors['last-name'] = 'Last Name cannot be empty.';
        } elseif (!preg_match('/^[A-Za-z ]+$/', $lastName)) {
            $errors['last-name'] = 'Last Name should contain only letters.';
        }

        // ---- Rule 1: username (letters/digits/underscore, 4-20 chars) ----
        if (empty($username)) {
            $errors['username'] = 'Username cannot be empty.';
        } elseif (strlen($username) < 4 || strlen($username) > 20) {
            $errors['username'] = 'Username must be 4 to 20 characters long.';
        } elseif (!ctype_alnum(str_replace('_', '', $username))) {
            $errors['username'] = 'Username can contain only letters, numbers and underscore.';
        }

        // ---- Rule 2: university email must be valid and end with .edu or .edu.bd ----
        if (empty($uniEmail)) {
            $errors['university-email'] = 'University Email cannot be empty.';
        } elseif (!filter_var($uniEmail, FILTER_VALIDATE_EMAIL)) {
            $errors['university-email'] = 'Enter a valid email address.';
        } elseif (!str_ends_with($uniEmail, '.edu') && !str_ends_with($uniEmail, '.edu.bd')) {
            $errors['university-email'] = 'University email must end with .edu or .edu.bd.';
        }

        // Personal email: valid, and different from the university email
        if (empty($persEmail)) {
            $errors['personal-email'] = 'Personal Email cannot be empty.';
        } elseif (!filter_var($persEmail, FILTER_VALIDATE_EMAIL)) {
            $errors['personal-email'] = 'Enter a valid email address.';
        } elseif (strcmp(strtolower($persEmail), strtolower($uniEmail)) === 0) {
            $errors['personal-email'] = 'Personal email must be different from the university email.';
        }

        // ---- Rule 3: student ID digits only, 7 to 10 digits ----
        if (empty($studentId)) {
            $errors['student-id'] = 'Student ID cannot be empty.';
        } elseif (!ctype_digit($studentId)) {
            $errors['student-id'] = 'Student ID must contain digits only.';
        } elseif (strlen($studentId) < 7 || strlen($studentId) > 10) {
            $errors['student-id'] = 'Student ID must be 7 to 10 digits long.';
        }

        // Program / study year / graduation year must be a listed option
        if (!in_array($program, $this->programs)) {
            $errors['program'] = 'Please select a valid program.';
        }

        if (!in_array($studyYear, $this->studyYears)) {
            $errors['study-year'] = 'Please select your study year.';
        }

        // ---- Rule 4: graduation year must be selected and numeric ----
        if (!in_array($gradYear, $this->graduationYears) || !is_numeric($gradYear)) {
            $errors['graduation-year'] = 'Please select a valid graduation year.';
        }

        // Phone: exactly 11 digits (same as JS rule)
        if (empty($phone)) {
            $errors['contact-number'] = 'Phone number cannot be empty.';
        } elseif (!preg_match('/^[0-9]{11}$/', $phone)) {
            $errors['contact-number'] = 'Phone number must contain exactly 11 digits.';
        }

        if (empty($address)) {
            $errors['current-address'] = 'Current address cannot be empty.';
        }

        if (empty($city)) {
            $errors['city'] = 'City cannot be empty.';
        } elseif (!preg_match('/^[A-Za-z ]+$/', $city)) {
            $errors['city'] = 'City should contain only letters.';
        }

        if (empty($country)) {
            $errors['country'] = 'Country cannot be empty.';
        }

        // ---- Rule 5: skills optional, but if given max 20 words, comma separated ----
        if (!empty($skills)) {
            if (str_word_count($skills) > 20) {
                $errors['skills'] = 'Skills must not be more than 20 words.';
            } elseif (!str_contains($skills, ',') && str_word_count($skills) > 1) {
                $errors['skills'] = 'Separate multiple skills with commas.';
            }
        }

        // Password: not empty, 6+ chars, at least one number
        if (empty($password)) {
            $errors['password'] = 'Password cannot be empty.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must contain at least 6 characters.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Password must contain at least one number.';
        }

        if (empty($confirm)) {
            $errors['confirm-password'] = 'Please confirm your password.';
        } elseif (strcmp($password, $confirm) !== 0) {
            $errors['confirm-password'] = 'Passwords do not match.';
        }

        if (!isset($_POST['terms'])) {
            $errors['terms'] = 'You must agree to the terms and conditions.';
        }

        return $errors;
    }

    // Called by the view when the form is submitted
    public function register()
    {
        $result = ['errors' => [], 'success' => false];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $result;
        }

        // CSRF check (same approach as the login page)
        $token = $_POST['csrf_token'] ?? '';
        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $result['errors']['form'] = 'Invalid request. Please reload the page and try again.';
            return $result;
        }

        $result['errors'] = $this->validateRegistration();

        // Username / email / student ID must not already exist
        if (empty($result['errors'])) {
            $duplicate = $this->studentModel->findDuplicate(
                $this->input('username'),
                $this->input('university-email'),
                $this->input('student-id')
            );

            if ($duplicate !== null) {
                $result['errors'][$duplicate] = 'This value is already registered.';
            }
        }

        // Save to the database
        if (empty($result['errors'])) {
            $saved = $this->studentModel->createStudent([
                'first_name'       => $this->input('first-name'),
                'last_name'        => $this->input('last-name'),
                'username'         => $this->input('username'),
                'university_email' => $this->input('university-email'),
                'personal_email'   => $this->input('personal-email'),
                'student_id'       => $this->input('student-id'),
                'program'          => $this->input('program'),
                'study_year'       => $this->input('study-year'),
                'graduation_year'  => $this->input('graduation-year'),
                'contact_number'   => $this->input('contact-number'),
                'current_address'  => $this->input('current-address'),
                'city'             => $this->input('city'),
                'country'          => $this->input('country'),
                'skills'           => $this->input('skills'),
                'password'         => $_POST['password']
            ]);

            if ($saved) {
                $result['success'] = true;
            } else {
                $result['errors']['form'] = 'Registration failed. Please try again.';
            }
        }

        return $result;
    }

    // Data for the student dashboard
    public function dashboard($userId)
    {
        $profile = $this->studentModel->getProfile($userId);

        if (!$profile) {
            return null;
        }

        return [
            'profile' => $profile,
            'stats'   => $this->studentModel->getApplicationStats($profile['student_id'])
        ];
    }

    // ---------- helpers for the logged-in student pages ----------

    public function checkCsrf()
    {
        $token = $_POST['csrf_token'] ?? '';

        return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function studentId($userId)
    {
        return $this->studentModel->getStudentId($userId);
    }

    // Edit profile: returns [errors]; empty array = saved
    public function updateProfile($userId)
    {
        $errors = $this->validateProfile();

        if (empty($errors)) {
            $saved = $this->studentModel->updateProfile($userId, [
                'first_name'      => $this->input('first-name'),
                'last_name'       => $this->input('last-name'),
                'personal_email'  => $this->input('personal-email'),
                'program'         => $this->input('program'),
                'study_year'      => $this->input('study-year'),
                'graduation_year' => $this->input('graduation-year'),
                'contact_number'  => $this->input('contact-number'),
                'current_address' => $this->input('current-address'),
                'city'            => $this->input('city'),
                'country'         => $this->input('country'),
                'skills'          => $this->input('skills')
            ]);

            if (!$saved) {
                $errors['form'] = 'Could not update the profile. Please try again.';
            }
        }

        return $errors;
    }

    private function validateProfile()
    {
        $errors = [];

        $first = $this->input('first-name');
        $last  = $this->input('last-name');
        $email = $this->input('personal-email');
        $phone = $this->input('contact-number');
        $city  = $this->input('city');
        $skills = $this->input('skills');

        if (empty($first) || !preg_match('/^[A-Za-z ]+$/', $first)) {
            $errors['first-name'] = 'First Name is required and must contain only letters.';
        }
        if (empty($last) || !preg_match('/^[A-Za-z ]+$/', $last)) {
            $errors['last-name'] = 'Last Name is required and must contain only letters.';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['personal-email'] = 'Enter a valid personal email address.';
        }
        if (!in_array($this->input('program'), $this->programs)) {
            $errors['program'] = 'Please select a valid program.';
        }
        if (!in_array($this->input('study-year'), $this->studyYears)) {
            $errors['study-year'] = 'Please select your study year.';
        }
        if (!in_array($this->input('graduation-year'), $this->graduationYears)) {
            $errors['graduation-year'] = 'Please select a valid graduation year.';
        }
        if (!preg_match('/^[0-9]{11}$/', $phone)) {
            $errors['contact-number'] = 'Phone number must contain exactly 11 digits.';
        }
        if (empty($this->input('current-address'))) {
            $errors['current-address'] = 'Current address cannot be empty.';
        }
        if (empty($city) || !preg_match('/^[A-Za-z ]+$/', $city)) {
            $errors['city'] = 'City is required and must contain only letters.';
        }
        if (empty($this->input('country'))) {
            $errors['country'] = 'Country cannot be empty.';
        }
        if (!empty($skills) && str_word_count($skills) > 20) {
            $errors['skills'] = 'Skills must not be more than 20 words.';
        }

        return $errors;
    }

    // Change password: returns [errors]; empty array = changed
    public function changePassword($userId)
    {
        $errors = [];

        $current = $_POST['current-password'] ?? '';
        $new     = $_POST['new-password'] ?? '';
        $confirm = $_POST['confirm-new-password'] ?? '';

        if (empty($current)) {
            $errors['current-password'] = 'Enter your current password.';
        }
        if (empty($new)) {
            $errors['new-password'] = 'New password cannot be empty.';
        } elseif (strlen($new) < 6) {
            $errors['new-password'] = 'Password must contain at least 6 characters.';
        } elseif (!preg_match('/[0-9]/', $new)) {
            $errors['new-password'] = 'Password must contain at least one number.';
        }
        if (strcmp($new, $confirm) !== 0) {
            $errors['confirm-new-password'] = 'Passwords do not match.';
        }

        if (empty($errors) && !$this->studentModel->changePassword($userId, $current, $new)) {
            $errors['current-password'] = 'Current password is incorrect.';
        }

        return $errors;
    }

    public function internships($studentId, $keyword, $type)
    {
        return $this->studentModel->searchInternships($studentId, trim($keyword), trim($type));
    }

    public function internshipTypes()
    {
        return $this->studentModel->getInternshipTypes();
    }

    // Apply: returns an error message, or '' on success
    public function apply($studentId)
    {
        $internshipId = $_POST['internship_id'] ?? '';
        $cover = $this->input('cover-letter');

        if (!ctype_digit((string) $internshipId)) {
            return 'Invalid internship.';
        }
        if (strlen($cover) > 2000) {
            return 'Cover letter must not be longer than 2000 characters.';
        }

        $result = $this->studentModel->applyForInternship($studentId, (int) $internshipId, $cover);

        if ($result === 'duplicate') {
            return 'You have already applied for this internship.';
        }
        if ($result === 'invalid') {
            return 'This internship is not available.';
        }

        return '';
    }

    public function applications($studentId)
    {
        return $this->studentModel->getApplications($studentId);
    }

    public function withdraw($studentId)
    {
        $id = $_POST['application_id'] ?? '';

        if (!ctype_digit((string) $id)) {
            return false;
        }

        return $this->studentModel->withdrawApplication($studentId, (int) $id);
    }

    public function deleteAccount($userId)
    {
        return $this->studentModel->deleteAccount($userId, $_POST['password'] ?? '');
    }

    public function profile($userId)
    {
        return $this->studentModel->getProfile($userId);
    }

    // AJAX: availability check for the registration form. Returns an array for json_encode().
    public function checkAvailability($field, $value)
    {
        $value = trim($value);

        if ($value === '') {
            return ['available' => false, 'message' => 'Value is empty.'];
        }

        if ($field === 'username' && !preg_match('/^[A-Za-z0-9_]{4,20}$/', $value)) {
            return ['available' => false, 'message' => 'Username must be 4 to 20 letters, numbers or underscore.'];
        }
        if ($field === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return ['available' => false, 'message' => 'Enter a valid email address.'];
        }
        if ($field === 'student-id' && !ctype_digit($value)) {
            return ['available' => false, 'message' => 'Student ID must contain digits only.'];
        }

        if ($this->studentModel->isTaken($field, $value)) {
            return ['available' => false, 'message' => 'Already registered.'];
        }

        return ['available' => true, 'message' => 'Available.'];
    }
}