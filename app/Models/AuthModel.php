<?php

class AuthModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function authenticate($identifier, $password, $accountType)
    {
        $sql = "SELECT
                    u.user_id,
                    u.email,
                    u.password_hash,
                    u.role,
                    u.account_status,
                    COALESCE(
                        s.username,
                        a.staff_id,
                        u.email
                    ) AS login_identifier
                FROM users u
                LEFT JOIN students s
                    ON u.user_id = s.user_id
                LEFT JOIN admins a
                    ON u.user_id = a.user_id
                WHERE (
                    u.email = :email
                    OR s.username = :username
                    OR s.university_student_id = :student_id
                    OR a.staff_id = :staff_id
                )
                AND u.role = :role
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':email' => $identifier,
            ':username' => $identifier,
            ':student_id' => $identifier,
            ':staff_id' => $identifier,
            ':role' => $accountType
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        if ($user['account_status'] !== 'active') {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        unset($user['password_hash']);

        return $user;
    }
}
