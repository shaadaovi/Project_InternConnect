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

    public function profile($userId)
    {
        $stmt = $this->conn->prepare(
            "SELECT f.*, u.email FROM faculty f
             JOIN users u ON u.user_id = f.user_id
             WHERE f.user_id = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($userId, $d)
    {
        $stmt = $this->conn->prepare(
            "UPDATE faculty SET full_name = ?, contact_number = ?, university = ?,
                faculty_expertise = ? WHERE user_id = ?"
        );
        return $stmt->execute([
            $d['fullName'], $d['contact'], $d['university'], $d['expertise'], $userId
        ]);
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
