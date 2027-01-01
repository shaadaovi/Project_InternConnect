<?php

class CompanyModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return (bool) $stmt->fetch();
    }

    // Insert into users and companies together
    public function create($d)
    {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO users (email, password_hash, role, account_status)
                 VALUES (?, ?, 'company', 'active')"
            );
            $stmt->execute([$d['email'], password_hash($d['password'], PASSWORD_DEFAULT)]);

            $stmt = $this->conn->prepare(
                "INSERT INTO companies (user_id, company_name, industry, website, company_size,
                    address, description, recruiter_name, designation, contact_number)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $this->conn->lastInsertId(), $d['company_name'], $d['industry'], $d['website'],
                $d['company_size'], $d['address'], $d['description'], $d['recruiter_name'],
                $d['designation'], $d['phone']
            ]);

            return $this->conn->commit();
        } catch (PDOException $error) {
            $this->conn->rollBack();
            error_log($error->getMessage());
            return false;
        }
    }

    public function profile($userId)
    {
        $stmt = $this->conn->prepare(
            "SELECT c.*, u.email FROM companies c
             JOIN users u ON u.user_id = c.user_id WHERE c.user_id = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($userId, $d)
    {
        $stmt = $this->conn->prepare(
            "UPDATE companies SET company_name = ?, website = ?, address = ?, description = ?,
                recruiter_name = ?, designation = ?, contact_number = ? WHERE user_id = ?"
        );
        return $stmt->execute([$d['company_name'], $d['website'], $d['address'], $d['description'],
            $d['recruiter_name'], $d['designation'], $d['phone'], $userId]);
    }

    public function internships($companyId)
    {
        $stmt = $this->conn->prepare("SELECT * FROM internships WHERE company_id = ? ORDER BY internship_id DESC");
        $stmt->execute([$companyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // New and edited posts go back to pending for admin approval
    public function saveInternship($companyId, $id, $d)
    {
        $values = [$d['title'], $d['description'], $d['requirements'], $d['location'],
            $d['internship_type'], $d['duration'], $d['stipend'], $d['deadline']];

        if ($id) {
            $sql = "UPDATE internships SET title = ?, description = ?, requirements = ?, location = ?,
                internship_type = ?, duration = ?, stipend = ?, application_deadline = ?, status = 'pending'
                WHERE internship_id = ? AND company_id = ?";
            $values[] = $id;
        } else {
            $sql = "INSERT INTO internships (title, description, requirements, location, internship_type,
                duration, stipend, application_deadline, company_id) VALUES (?,?,?,?,?,?,?,?,?)";
        }
        $values[] = $companyId;
        return $this->conn->prepare($sql)->execute($values);
    }

    public function deleteInternship($companyId, $id)
    {
        return $this->conn->prepare("DELETE FROM internships WHERE internship_id = ? AND company_id = ?")
            ->execute([$id, $companyId]);
    }

    public function stats($companyId)
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total,
                COALESCE(SUM(status = 'approved'), 0) AS approved,
                COALESCE(SUM(status = 'pending'), 0) AS pending,
                (SELECT COUNT(*) FROM applications a
                 JOIN internships i ON i.internship_id = a.internship_id
                 WHERE i.company_id = ?) AS applicants
             FROM internships WHERE company_id = ?"
        );
        $stmt->execute([$companyId, $companyId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
