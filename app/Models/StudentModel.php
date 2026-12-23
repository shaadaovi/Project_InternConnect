<?php

class StudentModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Returns the name of the field that is already taken, or null if all are free
    public function findDuplicate($username, $universityEmail, $studentId)
    {
        $sql = "SELECT s.username, s.university_email, s.university_student_id
                FROM students s
                WHERE s.username = :username
                   OR s.university_email = :email
                   OR s.university_student_id = :student_id
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username'   => $username,
            ':email'      => $universityEmail,
            ':student_id' => $studentId
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            if ($row['username'] === $username) {
                return 'username';
            }
            if ($row['university_email'] === $universityEmail) {
                return 'university-email';
            }
            return 'student-id';
        }

        // The users table also needs a unique email
        $stmt = $this->conn->prepare("SELECT user_id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $universityEmail]);

        return $stmt->fetch() ? 'university-email' : null;
    }

    // CREATE: inserts into users and students inside one transaction
    public function createStudent($data)
    {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO users (email, password_hash, role, account_status)
                 VALUES (:email, :password_hash, 'student', 'active')"
            );
            $stmt->execute([
                ':email'         => $data['university_email'],
                ':password_hash' => password_hash($data['password'], PASSWORD_DEFAULT)
            ]);

            $userId = $this->conn->lastInsertId();

            $stmt = $this->conn->prepare(
                "INSERT INTO students
                    (user_id, first_name, last_name, username, university_email,
                     personal_email, university_student_id, program, study_year,
                     graduation_year, contact_number, current_address, city,
                     country, skills)
                 VALUES
                    (:user_id, :first_name, :last_name, :username, :university_email,
                     :personal_email, :student_id, :program, :study_year,
                     :graduation_year, :contact_number, :current_address, :city,
                     :country, :skills)"
            );
            $stmt->execute([
                ':user_id'          => $userId,
                ':first_name'       => $data['first_name'],
                ':last_name'        => $data['last_name'],
                ':username'         => $data['username'],
                ':university_email' => $data['university_email'],
                ':personal_email'   => $data['personal_email'],
                ':student_id'       => $data['student_id'],
                ':program'          => $data['program'],
                ':study_year'       => $data['study_year'],
                ':graduation_year'  => $data['graduation_year'],
                ':contact_number'   => $data['contact_number'],
                ':current_address'  => $data['current_address'],
                ':city'             => $data['city'],
                ':country'          => $data['country'],
                ':skills'           => $data['skills']
            ]);

            $this->conn->commit();
            return true;

        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    // READ (operation 1): student profile joined with the login account
    public function getProfile($userId)
    {
        $stmt = $this->conn->prepare(
            "SELECT s.*, u.email, u.account_status, u.created_at AS joined_at
             FROM students s
             JOIN users u ON u.user_id = s.user_id
             WHERE s.user_id = :user_id
             LIMIT 1"
        );
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // READ (operation 2): number of applications per status for the dashboard
    public function getApplicationStats($studentId)
    {
        $stmt = $this->conn->prepare(
            "SELECT status, COUNT(*) AS total
             FROM applications
             WHERE student_id = :student_id
             GROUP BY status"
        );
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // Helper: student_id from the logged-in user_id
    public function getStudentId($userId)
    {
        $stmt = $this->conn->prepare("SELECT student_id FROM students WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchColumn();
    }

    // UPDATE (operation 3): edit profile (university email, username and ID stay fixed)
    public function updateProfile($userId, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE students
             SET first_name = :first_name, last_name = :last_name,
                 personal_email = :personal_email, program = :program,
                 study_year = :study_year, graduation_year = :graduation_year,
                 contact_number = :contact_number, current_address = :current_address,
                 city = :city, country = :country, skills = :skills
             WHERE user_id = :user_id"
        );

        return $stmt->execute([
            ':first_name'      => $data['first_name'],
            ':last_name'       => $data['last_name'],
            ':personal_email'  => $data['personal_email'],
            ':program'         => $data['program'],
            ':study_year'      => $data['study_year'],
            ':graduation_year' => $data['graduation_year'],
            ':contact_number'  => $data['contact_number'],
            ':current_address' => $data['current_address'],
            ':city'            => $data['city'],
            ':country'         => $data['country'],
            ':skills'          => $data['skills'],
            ':user_id'         => $userId
        ]);
    }

    // UPDATE (operation 4): change password after checking the current one
    public function changePassword($userId, $currentPassword, $newPassword)
    {
        $stmt = $this->conn->prepare("SELECT password_hash FROM users WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($currentPassword, $hash)) {
            return false;
        }

        $stmt = $this->conn->prepare("UPDATE users SET password_hash = :hash WHERE user_id = :user_id");

        return $stmt->execute([
            ':hash'    => password_hash($newPassword, PASSWORD_DEFAULT),
            ':user_id' => $userId
        ]);
    }

    // READ / SEARCH (operation 5): approved internships, optional keyword and type filter
    public function searchInternships($studentId, $keyword = '', $type = '')
    {
        $sql = "SELECT i.internship_id, i.title, i.description, i.requirements, i.location,
                       i.internship_type, i.duration, i.stipend, i.application_deadline,
                       c.company_name,
                       (SELECT COUNT(*) FROM applications a
                        WHERE a.internship_id = i.internship_id
                          AND a.student_id = :student_id) AS already_applied
                FROM internships i
                JOIN companies c ON c.company_id = i.company_id
                WHERE i.status = 'approved'
                  AND (i.application_deadline IS NULL OR i.application_deadline >= CURDATE())";

        $params = [':student_id' => $studentId];

        if ($keyword !== '') {
            $sql .= " AND (i.title LIKE :kw1 OR c.company_name LIKE :kw2 OR i.location LIKE :kw3)";
            $params[':kw1'] = '%' . $keyword . '%';
            $params[':kw2'] = '%' . $keyword . '%';
            $params[':kw3'] = '%' . $keyword . '%';
        }

        if ($type !== '') {
            $sql .= " AND i.internship_type = :type";
            $params[':type'] = $type;
        }

        $sql .= " ORDER BY i.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Internship types for the filter drop-down
    public function getInternshipTypes()
    {
        $stmt = $this->conn->query(
            "SELECT DISTINCT internship_type FROM internships
             WHERE status = 'approved' AND internship_type IS NOT NULL AND internship_type <> ''
             ORDER BY internship_type"
        );

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // CREATE (operation 6): apply for an internship
    public function applyForInternship($studentId, $internshipId, $coverLetter)
    {
        // Internship must exist and be approved
        $stmt = $this->conn->prepare("SELECT internship_id FROM internships WHERE internship_id = :id AND status = 'approved'");
        $stmt->execute([':id' => $internshipId]);

        if (!$stmt->fetch()) {
            return 'invalid';
        }

        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO applications (internship_id, student_id, cover_letter)
                 VALUES (:internship_id, :student_id, :cover_letter)"
            );
            $stmt->execute([
                ':internship_id' => $internshipId,
                ':student_id'    => $studentId,
                ':cover_letter'  => $coverLetter
            ]);

            return 'ok';

        } catch (PDOException $e) {
            // unique key (internship_id, student_id): already applied
            return 'duplicate';
        }
    }

    // READ (operation 7): my applications
    public function getApplications($studentId)
    {
        $stmt = $this->conn->prepare(
            "SELECT a.application_id, a.status, a.applied_at, a.cover_letter,
                    i.title, i.location, c.company_name
             FROM applications a
             JOIN internships i ON i.internship_id = a.internship_id
             JOIN companies c ON c.company_id = i.company_id
             WHERE a.student_id = :student_id
             ORDER BY a.applied_at DESC"
        );
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // DELETE (operation 8): withdraw (remove) an application that is still 'submitted'
    public function withdrawApplication($studentId, $applicationId)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM applications
             WHERE application_id = :application_id
               AND student_id = :student_id
               AND status = 'submitted'"
        );
        $stmt->execute([
            ':application_id' => $applicationId,
            ':student_id'     => $studentId
        ]);

        return $stmt->rowCount() > 0;
    }

    // DELETE (operation 9): delete the whole account (students row and applications cascade)
    public function deleteAccount($userId, $password)
    {
        $stmt = $this->conn->prepare("SELECT password_hash FROM users WHERE user_id = :user_id AND role = 'student' LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($password, $hash)) {
            return false;
        }

        $stmt = $this->conn->prepare("DELETE FROM users WHERE user_id = :user_id AND role = 'student'");

        return $stmt->execute([':user_id' => $userId]);
    }

    // READ (operation 10): is a username / university email / student ID already taken? (used by AJAX)
    public function isTaken($field, $value)
    {
        $columns = [
            'username'   => ['students', 'username'],
            'email'      => ['users', 'email'],
            'student-id' => ['students', 'university_student_id']
        ];

        if (!isset($columns[$field])) {
            return false;
        }

        list($table, $column) = $columns[$field];

        // table and column come from the fixed list above, never from the user
        $stmt = $this->conn->prepare("SELECT 1 FROM $table WHERE $column = :value LIMIT 1");
        $stmt->execute([':value' => $value]);

        return (bool) $stmt->fetchColumn();
    }
}