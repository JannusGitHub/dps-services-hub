<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Ramsey\Uuid\Uuid;

class EmailGroup {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllEmailGroups() {
        $query = "SELECT * FROM email_groups WHERE status = 'active' ORDER BY group_name";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getEmailGroupByUUId($id) {
        $query = "SELECT * FROM email_groups WHERE uuid = ?";
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
        $stmt->bind_param('s', $id);
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            return "No Email Group found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function addEmailGroup($groupName, $emailAddresses) {
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $query = 'INSERT INTO email_groups (uuid, group_name, email_addresses, status, created_at, created_by) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        $status = 'active';
        $stmt->bind_param('sssssi', $uuid, $groupName, $emailAddresses, $status, $current_date, $userid);
        return $stmt->execute();
    }

    public function updateEmailGroup($groupName, $emailAddresses, $id) {
        $query = 'UPDATE email_groups SET group_name = ?, email_addresses = ? WHERE uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sss', $groupName, $emailAddresses, $id);
        return $stmt->execute();
    }

    public function deleteEmailGroup($id) {
        // Remove pivot associations so deleted group no longer appears on news cards
        $cleanup = $this->db->prepare('DELETE ceg FROM card_email_groups ceg JOIN email_groups eg ON eg.id = ceg.email_group_id WHERE eg.uuid = ?');
        $cleanup->bind_param('s', $id);
        $cleanup->execute();

        $status = 'deleted';
        $query = 'UPDATE email_groups SET status = ? WHERE uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }

    /** Return all active email groups marked as Monthly Digest recipients. */
    public function getDigestGroups() {
        $query = "SELECT * FROM email_groups WHERE for_digest = 1 AND status = 'active' ORDER BY group_name";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Toggle the for_digest flag on a single group. */
    public function setDigestFlag($uuid, $value) {
        $v = $value ? 1 : 0;
        $query = 'UPDATE email_groups SET for_digest = ? WHERE uuid = ?';
        $stmt  = $this->db->prepare($query);
        $stmt->bind_param('is', $v, $uuid);
        return $stmt->execute();
    }

    /** Fetch all email addresses belonging to digest groups (deduplicated). */
    public function getDigestEmails() {
        $groups = $this->getDigestGroups();
        $emails = [];
        foreach ($groups as $group) {
            foreach (explode(',', $group['email_addresses']) as $email) {
                $email = trim($email);
                if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[] = $email;
                }
            }
        }
        return array_unique($emails);
    }

    public function getEmailsByGroupIds($groupIds) {
        if (empty($groupIds)) {
            return [];
        }

        $placeholders = str_repeat('?,', count($groupIds) - 1) . '?';
        $query = "SELECT group_name, email_addresses FROM email_groups WHERE uuid IN ($placeholders) AND status = 'active'";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param(str_repeat('s', count($groupIds)), ...$groupIds);
        $stmt->execute();
        $result = $stmt->get_result();

        $emails = [];
        while ($row = $result->fetch_assoc()) {
            $groupEmails = explode(',', $row['email_addresses']);
            foreach ($groupEmails as $email) {
                $email = trim($email);
                if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[] = $email;
                }
            }
        }

        return array_unique($emails);
    }

    public function getNewsCardsByGroupId($groupId) {
        $query = "SELECT c.card_title
                  FROM cards c
                  JOIN card_email_groups ceg ON ceg.card_id = c.card_id
                  WHERE ceg.email_group_id = ? AND c.status = 'active'
                  ORDER BY c.card_title";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $groupId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}