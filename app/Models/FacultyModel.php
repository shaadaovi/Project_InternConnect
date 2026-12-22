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

    public function searchStudents($keyword)
    {
        $stmt = $this->conn->prepare(
            "SELECT student_id, first_name, last_name, university_student_id, program
             FROM students
             WHERE CONCAT(first_name, ' ', last_name) LIKE ?
                OR university_student_id LIKE ? OR program LIKE ?
             ORDER BY first_name, last_name LIMIT 20"
        );
        $like = '%' . $keyword . '%';
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function student($studentId)
    {
        $stmt = $this->conn->prepare(
            "SELECT student_id, first_name, last_name, university_student_id, program, skills
             FROM students WHERE student_id = ?"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function applications($studentId)
    {
        $stmt = $this->conn->prepare(
            "SELECT i.title, c.company_name, a.status, a.applied_at
             FROM applications a
             JOIN internships i ON i.internship_id = a.internship_id
             JOIN companies c ON c.company_id = i.company_id
             WHERE a.student_id = ?
             ORDER BY a.applied_at DESC"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addNote($facultyId, $studentId, $note)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO faculty_notes (faculty_id, student_id, note) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$facultyId, $studentId, $note]);
    }

    public function notes($facultyId)
    {
        $stmt = $this->conn->prepare(
            "SELECT n.note_id, n.note, n.updated_at, s.first_name, s.last_name,
                    s.university_student_id
             FROM faculty_notes n
             JOIN students s ON s.student_id = n.student_id
             WHERE n.faculty_id = ?
             ORDER BY n.updated_at DESC, n.note_id DESC"
        );
        $stmt->execute([$facultyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // faculty_id in the WHERE clause stops one faculty member changing another's note.
    public function updateNote($facultyId, $noteId, $note)
    {
        $stmt = $this->conn->prepare(
            "UPDATE faculty_notes SET note = ? WHERE note_id = ? AND faculty_id = ?"
        );
        return $stmt->execute([$note, $noteId, $facultyId]);
    }

    public function deleteNote($facultyId, $noteId)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM faculty_notes WHERE note_id = ? AND faculty_id = ?"
        );
        return $stmt->execute([$noteId, $facultyId]);
    }
}
