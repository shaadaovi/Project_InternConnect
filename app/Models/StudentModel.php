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
}