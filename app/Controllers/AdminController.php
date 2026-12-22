
<?php

require_once __DIR__ . '/../Models/AdminModel.php';

class AdminController
{
    private $adminModel;

    public function __construct($db)
    {
        $this->adminModel = new AdminModel($db);
    }

    public function index()
    {
        return $this->adminModel->getAllAdmins();
    }
    public function searchAdmins($keyword)
{
    return $this->adminModel->searchAdmins($keyword);
}

public function updateAdminStatus($userId, $status, $currentAdminUserId)
{
    return $this->adminModel->updateAdminStatus(
        $userId,
        $status,
        $currentAdminUserId
    );
}

    public function dashboard()
    {
        return $this->adminModel->getDashboardStats();
    }

    public function users()
    {
        return $this->adminModel->getAllUsers();
    }

    public function search($keyword)
    {
        return $this->adminModel->searchUsers($keyword);
    }

    public function updateUserStatus($userId, $status)
    {
        return $this->adminModel->updateUserStatus(
            $userId,
            $status
        );
    }

    public function internships()
    {
        return $this->adminModel->getAllInternships();
    }

    public function updateInternshipStatus($internshipId, $status)
    {
        return $this->adminModel->updateInternshipStatus(
            $internshipId,
            $status
        );
    }

    public function announcements()
    {
        return $this->adminModel->getAllAnnouncements();
    }

    public function createAnnouncement($adminId, $title, $message, $audience)
    {
        return $this->adminModel->createAnnouncement(
            $adminId,
            $title,
            $message,
            $audience
        );
    }

    public function createAdminInvitation(
        $codeHash,
        $adminRole,
        $createdBy,
        $expiresAt
    ) {
        return $this->adminModel->createAdminInvitation(
            $codeHash,
            $adminRole,
            $createdBy,
            $expiresAt
        );
    }

    public function adminInvitations()
    {
        return $this->adminModel->getAllAdminInvitations();
    }

    public function verifyAdminInvitation($invitationCode)
    {
        return $this->adminModel->verifyAdminInvitation(
            $invitationCode
        );
    }

    public function registerAdmin($data)
    {
        return $this->adminModel->registerAdmin($data);
    }

    public function logActivity(
        $userId,
        $action,
        $description,
        $targetType = null,
        $targetId = null
    ) {
        return $this->adminModel->logAdminActivity(
            $userId,
            $action,
            $description,
            $targetType,
            $targetId
        );
    }

    public function activityLogs($limit = 100)
    {
        return $this->adminModel->getAllAdminActivityLogs($limit);
    }

public function updateAnnouncement($announcementId, $title, $message, $audience)
{
    return $this->adminModel->updateAnnouncement(
        $announcementId,
        $title,
        $message,
        $audience
    );
}

public function archiveAnnouncement($announcementId)
{
    return $this->adminModel->archiveAnnouncement(
        $announcementId
    );
}

}

?>
