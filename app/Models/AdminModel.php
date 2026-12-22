<?php

class AdminModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllAdmins()
{
    $sql = "SELECT
                admins.admin_id,
                admins.user_id,
                admins.full_name,
                admins.staff_id,
                admins.admin_role,
                users.email,
                users.account_status,
                admins.created_at
            FROM admins
            INNER JOIN users ON admins.user_id = users.user_id
            WHERE users.role = 'admin'
            ORDER BY admins.admin_id DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function searchAdmins($keyword)
{
    $keyword = trim($keyword);

    $sql = "SELECT
                admins.admin_id,
                admins.user_id,
                admins.full_name,
                admins.staff_id,
                admins.admin_role,
                users.email,
                users.account_status,
                admins.created_at
            FROM admins
            INNER JOIN users ON admins.user_id = users.user_id
            WHERE users.role = 'admin'
              AND (
                    admins.full_name LIKE :keyword
                    OR admins.staff_id LIKE :keyword
                    OR users.email LIKE :keyword
                    OR admins.admin_role LIKE :keyword
                  )
            ORDER BY admins.admin_id DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([
        ':keyword' => '%' . $keyword . '%'
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function updateAdminStatus($userId, $status, $currentAdminUserId)
{
    $userId = filter_var($userId, FILTER_VALIDATE_INT);

    $allowedStatuses = ['active', 'suspended'];

    if (
        $userId === false ||
        $userId <= 0 ||
        !in_array($status, $allowedStatuses, true) ||
        (int) $userId === (int) $currentAdminUserId
    ) {
        return false;
    }

    // Confirm that the target account is an administrator.
    $checkSql = "SELECT user_id
                 FROM users
                 WHERE user_id = :user_id
                   AND role = 'admin'
                 LIMIT 1";

    $checkStmt = $this->conn->prepare($checkSql);
    $checkStmt->execute([':user_id' => $userId]);

    if (!$checkStmt->fetch(PDO::FETCH_ASSOC)) {
        return false;
    }

    $sql = "UPDATE users
            SET account_status = :status
            WHERE user_id = :user_id
              AND role = 'admin'";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':status' => $status,
        ':user_id' => $userId
    ]);
}

    public function getDashboardStats()
    {
        $stats = [];

        $queries = [
            'students' => "SELECT COUNT(*) FROM students",
            'companies' => "SELECT COUNT(*) FROM companies",
            'faculty' => "SELECT COUNT(*) FROM faculty",
            'admins' => "SELECT COUNT(*) FROM admins",
            'pending_internships' =>
                "SELECT COUNT(*) FROM internships WHERE status = 'pending'"
        ];

        foreach ($queries as $key => $sql) {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            $stats[$key] = (int) $stmt->fetchColumn();
        }

        return $stats;
    }

    // Get all users with their profile information
    public function getAllUsers()
    {
        $sql = "SELECT
                    users.user_id,
                    users.email,
                    users.role,
                    users.account_status,
                    users.created_at,
                    CASE
                        WHEN users.role = 'student'
                            THEN CONCAT(students.first_name, ' ', students.last_name)
                        WHEN users.role = 'company'
                            THEN companies.company_name
                        WHEN users.role = 'faculty'
                            THEN faculty.university
                        WHEN users.role = 'admin'
                            THEN admins.full_name
                        ELSE 'Unknown'
                    END AS display_name
                FROM users
                LEFT JOIN students ON users.user_id = students.user_id
                LEFT JOIN companies ON users.user_id = companies.user_id
                LEFT JOIN faculty ON users.user_id = faculty.user_id
                LEFT JOIN admins ON users.user_id = admins.user_id
                ORDER BY users.user_id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Search users by name, email, or role
    public function searchUsers($keyword)
    {
        $sql = "SELECT
                    users.user_id,
                    users.email,
                    users.role,
                    users.account_status,
                    users.created_at,
                    CASE
                        WHEN users.role = 'student'
                            THEN CONCAT(students.first_name, ' ', students.last_name)
                        WHEN users.role = 'company'
                            THEN companies.company_name
                        WHEN users.role = 'faculty'
                            THEN faculty.university
                        WHEN users.role = 'admin'
                            THEN admins.full_name
                        ELSE 'Unknown'
                    END AS display_name
                FROM users
                LEFT JOIN students ON users.user_id = students.user_id
                LEFT JOIN companies ON users.user_id = companies.user_id
                LEFT JOIN faculty ON users.user_id = faculty.user_id
                LEFT JOIN admins ON users.user_id = admins.user_id
                WHERE
                    users.email LIKE :keyword
                    OR users.role LIKE :keyword
                    OR students.first_name LIKE :keyword
                    OR students.last_name LIKE :keyword
                    OR companies.company_name LIKE :keyword
                    OR faculty.university LIKE :keyword
                    OR admins.full_name LIKE :keyword
                ORDER BY users.user_id DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':keyword' => '%' . $keyword . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateUserStatus($userId, $status)
    {
        $allowedStatuses = ['active', 'suspended', 'pending'];

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $sql = "UPDATE users
                SET account_status = :status
                WHERE user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':user_id' => $userId
        ]);
    }
    public function getAllInternships()
{
    $sql = "SELECT
                internships.internship_id,
                internships.title,
                internships.location,
                internships.internship_type,
                internships.duration,
                internships.stipend,
                internships.application_deadline,
                internships.status,
                internships.created_at,
                companies.company_name
            FROM internships
            INNER JOIN companies
                ON internships.company_id = companies.company_id
            ORDER BY internships.created_at DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function updateInternshipStatus($internshipId, $status)
{
    $allowedStatuses = ['approved', 'rejected'];

    if (!in_array($status, $allowedStatuses, true)) {
        return false;
    }

    $sql = "UPDATE internships
            SET status = :status
            WHERE internship_id = :internship_id
            AND status = 'pending'";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':status' => $status,
        ':internship_id' => $internshipId
    ]);
}

public function getAllAnnouncements()
{
    $sql = "SELECT
                announcements.announcement_id,
                announcements.title,
                announcements.message,
                announcements.audience,
                announcements.status,
                announcements.published_at,
                announcements.created_at,
                admins.full_name AS admin_name
            FROM announcements
            INNER JOIN admins
                ON announcements.admin_id = admins.admin_id
            ORDER BY announcements.created_at DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function createAnnouncement($adminId, $title, $message, $audience)
{
    $allowedAudiences = ['all', 'students', 'companies', 'faculty'];

    if (!in_array($audience, $allowedAudiences, true)) {
        return false;
    }

    $sql = "INSERT INTO announcements
            (admin_id, title, message, audience, status, published_at)
            VALUES
            (:admin_id, :title, :message, :audience, 'published', NOW())";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':admin_id' => $adminId,
        ':title' => $title,
        ':message' => $message,
        ':audience' => $audience
    ]);
}

public function createAdminInvitation($codeHash, $adminRole, $createdBy, $expiresAt)
{
    $allowedRoles = [
        'verification-officer',
        'internship-moderator',
        'support-officer',
        'content-manager',
        'finance-officer'
    ];

    if (!in_array($adminRole, $allowedRoles, true)) {
        return false;
    }

    $sql = "INSERT INTO admin_invitations
            (invitation_code_hash, admin_role, created_by, expires_at)
            VALUES
            (:code_hash, :admin_role, :created_by, :expires_at)";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':code_hash' => $codeHash,
        ':admin_role' => $adminRole,
        ':created_by' => $createdBy,
        ':expires_at' => $expiresAt
    ]);
}
public function getAllAdminInvitations()
{
    $sql = "SELECT
                admin_invitations.invitation_id,
                admin_invitations.admin_role,
                admin_invitations.expires_at,
                admin_invitations.used_at,
                admin_invitations.created_at,
                admins.full_name AS created_by_name
            FROM admin_invitations
            INNER JOIN admins
                ON admin_invitations.created_by = admins.admin_id
            ORDER BY admin_invitations.created_at DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function verifyAdminInvitation($invitationCode)
{
    $codeHash = hash('sha256', $invitationCode);

    $sql = "SELECT
                invitation_id,
                admin_role,
                expires_at,
                used_at
            FROM admin_invitations
            WHERE invitation_code_hash = :code_hash
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);

    $stmt->execute([
        ':code_hash' => $codeHash
    ]);

    $invitation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$invitation) {
        return false;
    }

    if ($invitation['used_at'] !== null) {
        return false;
    }

    if (strtotime($invitation['expires_at']) <= time()) {
        return false;
    }

    return $invitation;
}
public function registerAdmin($data)
{
    try {
        $this->conn->beginTransaction();

        // Lock and verify the invitation.
        $codeHash = hash('sha256', $data['invitation_code']);

        $sql = "SELECT invitation_id, admin_role
                FROM admin_invitations
                WHERE invitation_code_hash = :code_hash
                AND used_at IS NULL
                AND expires_at > NOW()
                FOR UPDATE";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':code_hash' => $codeHash]);

        $invitation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$invitation ||
            $invitation['admin_role'] !== $data['admin_role']) {

            $this->conn->rollBack();
            return false;
        }

        // Create the user account.
        $sql = "INSERT INTO users
                (email, password_hash, role, account_status)
                VALUES (:email, :password_hash, 'admin', 'active')";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':email' => $data['email'],
            ':password_hash' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            )
        ]);

        $userId = $this->conn->lastInsertId();

        // Create the administrator profile.
        $sql = "INSERT INTO admins (
                    user_id,
                    full_name,
                    staff_id,
                    admin_role,
                    date_of_birth,
                    phone,
                    address,
                    city,
                    postal_code,
                    region,
                    country,
                    emergency_name,
                    emergency_relationship,
                    emergency_contact
                ) VALUES (
                    :user_id,
                    :full_name,
                    :staff_id,
                    :admin_role,
                    :date_of_birth,
                    :phone,
                    :address,
                    :city,
                    :postal_code,
                    :region,
                    :country,
                    :emergency_name,
                    :emergency_relationship,
                    :emergency_contact
                )";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId,
            ':full_name' => $data['full_name'],
            ':staff_id' => $data['staff_id'],
            ':admin_role' => $data['admin_role'],
            ':date_of_birth' => $data['date_of_birth'],
            ':phone' => $data['phone'],
            ':address' => $data['address'],
            ':city' => $data['city'],
            ':postal_code' => $data['postal_code'],
            ':region' => $data['region'],
            ':country' => $data['country'],
            ':emergency_name' => $data['emergency_name'],
            ':emergency_relationship' => $data['emergency_relationship'],
            ':emergency_contact' => $data['emergency_phone']
        ]);

        // Mark the invitation as used.
        $sql = "UPDATE admin_invitations
                SET used_at = NOW()
                WHERE invitation_id = :invitation_id
                AND used_at IS NULL";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':invitation_id' => $invitation['invitation_id']
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new Exception("Invitation could not be consumed.");
        }

        $this->conn->commit();

        return true;

    } catch (Throwable $error) {

        if ($this->conn->inTransaction()) {
            $this->conn->rollBack();
        }

        return false;
    }
}

   
    // Record administrator activities in the database.
    public function logAdminActivity(
        $userId,
        $action,
        $description,
        $targetType = null,
        $targetId = null
    ) {
        try {

            // Find the actual administrator profile ID.
            $adminQuery = "SELECT admin_id
                           FROM admins
                           WHERE user_id = :user_id
                           LIMIT 1";

            $adminStmt = $this->conn->prepare($adminQuery);

            $adminStmt->execute([
                ':user_id' => $userId
            ]);

            $adminId = $adminStmt->fetchColumn();

            // Do not insert a log without a valid admin profile.
            if (!$adminId) {
                error_log("Admin activity logging failed: No admin profile for user ID {$userId}.");
                return false;
            }

            // Insert activity record.
            $sql = "INSERT INTO admin_activity_logs
                    (
                        admin_id,
                        action,
                        description,
                        target_type,
                        target_id,
                        ip_address
                    )
                    VALUES
                    (
                        :admin_id,
                        :action,
                        :description,
                        :target_type,
                        :target_id,
                        :ip_address
                    )";

            $stmt = $this->conn->prepare($sql);

            return $stmt->execute([
                ':admin_id' => $adminId,
                ':action' => $action,
                ':description' => $description,
                ':target_type' => $targetType,
                ':target_id' => $targetId,
                ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
            ]);

        } catch (PDOException $e) {

            error_log("Admin activity logging error: " . $e->getMessage());
            return false;

        }
    }

    // Retrieve the latest administrator activity logs.
    public function getAllAdminActivityLogs($limit = 100)
    {
        $limit = max(1, min((int)$limit, 500));

        $sql = "SELECT
                    logs.log_id,
                    logs.admin_id,
                    admins.full_name AS admin_name,
                    logs.action,
                    logs.description,
                    logs.target_type,
                    logs.target_id,
                    logs.ip_address,
                    logs.created_at
                FROM admin_activity_logs AS logs
                LEFT JOIN admins
                    ON logs.admin_id = admins.admin_id
                ORDER BY logs.created_at DESC, logs.log_id DESC
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
        public function updateAnnouncement($announcementId, $title, $message, $audience)
    {
        $allowedAudiences = ['all', 'students', 'companies', 'faculty'];

        if (
            $announcementId <= 0 ||
            trim($title) === '' ||
            trim($message) === '' ||
            strlen($title) > 200 ||
            !in_array($audience, $allowedAudiences, true)
        ) {
            return false;
        }

        $sql = "UPDATE announcements
                SET title = :title,
                    message = :message,
                    audience = :audience
                WHERE announcement_id = :announcement_id
                  AND status != 'archived'";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':title' => $title,
            ':message' => $message,
            ':audience' => $audience,
            ':announcement_id' => $announcementId
        ]);
    }

    public function archiveAnnouncement($announcementId)
    {
        if ($announcementId <= 0) {
            return false;
        }

        $sql = "UPDATE announcements
                SET status = 'archived'
                WHERE announcement_id = :announcement_id
                  AND status != 'archived'";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':announcement_id' => $announcementId
        ]);

        return $stmt->rowCount() > 0;
    }







}
