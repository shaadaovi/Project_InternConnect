<?php

class FacultyModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT 1 FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return (bool) $stmt->fetchColumn();
    }

    public function employeeIdExists($employeeId)
    {
        $stmt = $this->conn->prepare("SELECT 1 FROM faculty WHERE employee_id = ?");
        $stmt->execute([$employeeId]);
        return (bool) $stmt->fetchColumn();
    }

    // Insert into users and faculty together
    public function create($d)
    {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO users (email, password_hash, role, account_status)
                 VALUES (?, ?, 'faculty', 'active')"
            );
            $stmt->execute([$d['email'], password_hash($d['password'], PASSWORD_DEFAULT)]);

            $stmt = $this->conn->prepare(
                "INSERT INTO faculty (user_id, full_name, employee_id, contact_number,
                    university, department, designation, faculty_expertise)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $this->conn->lastInsertId(), $d['fullName'], $d['facultyId'], $d['contact'],
                $d['university'], $d['department'], $d['designation'], $d['expertise']
            ]);

            return $this->conn->commit();
        } catch (PDOException $error) {
            $this->conn->rollBack();
            return false;
        }
    }
}
