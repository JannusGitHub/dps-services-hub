<?php
require_once __DIR__ . '/../models/EmailGroup.php';

class EmailGroupController {
    private $db;
    private $emailGroupModel;

    public function __construct($db) {
        $this->emailGroupModel = new EmailGroup($db);
    }

    /**
     * Validate and sanitise a comma-separated email string.
     * Returns only valid emails joined by ', '.
     * Throws an InvalidArgumentException if none are valid or input is empty.
     */
    private function sanitiseEmails(string $raw): string {
        $parts  = preg_split('/[\s,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY);
        $valid  = array_filter($parts, fn($e) => filter_var(trim($e), FILTER_VALIDATE_EMAIL) !== false);
        $valid  = array_unique(array_map('trim', $valid));
        if (empty($valid)) {
            throw new InvalidArgumentException('At least one valid email address is required.');
        }
        return implode(', ', $valid);
    }

    public function getEmailGroupModel() {
        return $this->emailGroupModel;
    }

    public function listEmailGroups() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }
        if ($_SESSION['user']['usertype'] !== 'admin') {
            header('Location: index.php?action=accessDenied');
            exit();
        }
        $emailGroups = $this->emailGroupModel->getAllEmailGroups();
        foreach ($emailGroups as &$group) {
            $group['news_cards'] = $this->emailGroupModel->getNewsCardsByGroupId($group['id']);
        }
        unset($group);
        include 'views/email-groups.php';
    }

    public function addEmailGroup($groupName, $emailAddresses) {
        if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
            header('Location: index.php?action=accessDenied');
            exit();
        }

        $groupName = trim($groupName);
        if ($groupName === '') {
            header('Location: index.php?action=email_groups&notif=error&msg=' . urlencode('Group Name is required.'));
            exit();
        }

        try {
            $emailAddresses = $this->sanitiseEmails($emailAddresses);
        } catch (InvalidArgumentException $e) {
            header('Location: index.php?action=email_groups&notif=error&msg=' . urlencode($e->getMessage()));
            exit();
        }

        $this->emailGroupModel->addEmailGroup($groupName, $emailAddresses);
        header('Location: index.php?action=email_groups&notif=add');
    }

    public function editEmailGroup($id) {
        if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
            header('Location: index.php?action=accessDenied');
            exit();
        }

        $emailGroups = $this->emailGroupModel->getAllEmailGroups();
        foreach ($emailGroups as &$group) {
            $group['news_cards'] = $this->emailGroupModel->getNewsCardsByGroupId($group['id']);
        }
        unset($group);
        $emailGroup = $this->emailGroupModel->getEmailGroupByUUId($id);
        include 'views/email-groups.php';
    }

    public function updateEmailGroup($groupName, $emailAddresses, $id) {
        if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
            header('Location: index.php?action=accessDenied');
            exit();
        }

        if (!isset($_POST['group_name'])) return;

        $groupName = trim($groupName);
        if ($groupName === '') {
            header('Location: index.php?action=editEmailGroup&id=' . urlencode($id) . '&notif=error&msg=' . urlencode('Group Name is required.'));
            exit();
        }

        try {
            $emailAddresses = $this->sanitiseEmails($emailAddresses);
        } catch (InvalidArgumentException $e) {
            header('Location: index.php?action=editEmailGroup&id=' . urlencode($id) . '&notif=error&msg=' . urlencode($e->getMessage()));
            exit();
        }

        $this->emailGroupModel->updateEmailGroup($groupName, $emailAddresses, $id);
        header('Location: index.php?action=email_groups&notif=update');
    }

    public function deleteEmailGroup($id) {
        if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
            header('Location: index.php?action=accessDenied');
            exit();
        }
        
        $this->emailGroupModel->deleteEmailGroup($id);
        header('Location: index.php?action=email_groups&notif=deleted');
    }

    public function getEmailGroupsForDropdown() {
        return $this->emailGroupModel->getAllEmailGroups();
    }
}