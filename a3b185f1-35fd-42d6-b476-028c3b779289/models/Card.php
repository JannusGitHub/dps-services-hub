<?php
use Ramsey\Uuid\Uuid;
class Card {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllCard($section_id, $limit = '', $homeDisplayOnly = false) {
        $now = gmdate('Y-m-d H:i:s');

        $statusClause    = "status = 'active'";
        $lifecycleClause = $homeDisplayOnly
            ? "AND display_on_home = 1 AND (publish_date IS NULL OR publish_date <= ?) AND (archive_date IS NULL OR archive_date > ?)"
            : "";

        if ($limit) {
            $query = "SELECT * FROM cards WHERE section_id = ? AND {$statusClause} {$lifecycleClause} ORDER BY custom_sort, card_id LIMIT ?";
            $stmt  = $this->db->prepare($query);
            $homeDisplayOnly
                ? $stmt->bind_param('issi', $section_id, $now, $now, $limit)
                : $stmt->bind_param('ii', $section_id, $limit);
        } else {
            $query = "SELECT * FROM cards WHERE section_id = ? AND {$statusClause} {$lifecycleClause} ORDER BY custom_sort, card_id";
            $stmt  = $this->db->prepare($query);
            $homeDisplayOnly
                ? $stmt->bind_param('iss', $section_id, $now, $now)
                : $stmt->bind_param('i', $section_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }
    

    public function addCard($section_id, $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $display_on_home = 0, $product_id = null, $publish_date = null, $archive_date = null, $auto_notify = 0) {
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $query = 'INSERT INTO cards (section_id, card_uuid, card_title, card_description, card_link, card_video, card_image, card_text, content_type, open_new_tab, enable_multiple_links, display_on_home, product_id, card_added, added_by, publish_date, archive_date, auto_notify) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);

        if ($stmt === false) {
            error_log("MySQL prepare error in addCard: " . $this->db->error);
            return false;
        }

        $stmt->bind_param('issssssssiiiisissi', $section_id, $uuid, $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $display_on_home, $product_id, $current_date, $userid, $publish_date, $archive_date, $auto_notify);

        if (!$stmt->execute()) {
            error_log("MySQL execute error in addCard: " . $stmt->error);
            return false;
        }

        return (int)$this->db->insert_id;
    }

    public function saveCardEmailGroups(int $card_id, array $group_ids): void {
        try {
            $del = $this->db->prepare("DELETE FROM card_email_groups WHERE card_id = ?");
            $del->bind_param('i', $card_id);
            $del->execute();

            if (!empty($group_ids)) {
                $ins = $this->db->prepare("INSERT IGNORE INTO card_email_groups (card_id, email_group_id) VALUES (?, ?)");
                foreach ($group_ids as $gid) {
                    $gid = (int)$gid;
                    $ins->bind_param('ii', $card_id, $gid);
                    $ins->execute();
                }
            }
        } catch (\Exception $e) {
            error_log("saveCardEmailGroups error: " . $e->getMessage());
        }
    }

    public function saveCardProducts(int $card_id, array $product_ids, bool $applies_to_all = false): void {
        try {
            $del = $this->db->prepare("DELETE FROM card_products WHERE card_id = ?");
            $del->bind_param('i', $card_id);
            $del->execute();

            if (!$applies_to_all && !empty($product_ids)) {
                $ins = $this->db->prepare("INSERT IGNORE INTO card_products (card_id, product_id) VALUES (?, ?)");
                foreach ($product_ids as $pid) {
                    $pid = (int)$pid;
                    $ins->bind_param('ii', $card_id, $pid);
                    $ins->execute();
                }
            }

            $updateStmt = $this->db->prepare("UPDATE cards SET applies_to_all_products = ? WHERE card_id = ?");
            $applies_to_all_int = $applies_to_all ? 1 : 0;
            $updateStmt->bind_param('ii', $applies_to_all_int, $card_id);
            $updateStmt->execute();
        } catch (\Exception $e) {
            error_log("saveCardProducts error: " . $e->getMessage());
        }
    }

    public function getCardProductIds(int $card_id): array {
        try {
            $stmt = $this->db->prepare("SELECT product_id FROM card_products WHERE card_id = ?");
            $stmt->bind_param('i', $card_id);
            $stmt->execute();
            return array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'product_id');
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getProductNamesForCards(array $cardIds): array {
        if (empty($cardIds)) return [];
        try {
            $placeholders = implode(',', array_fill(0, count($cardIds), '?'));
            $stmt = $this->db->prepare(
                "SELECT cp.card_id, p.product_name
                 FROM card_products cp
                 JOIN products p ON p.product_id = cp.product_id
                 WHERE cp.card_id IN ($placeholders)
                 ORDER BY cp.card_id, p.product_name"
            );
            $stmt->bind_param(str_repeat('i', count($cardIds)), ...$cardIds);
            $stmt->execute();
            $map = [];
            foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
                $map[$row['card_id']][] = $row['product_name'];
            }
            return $map;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getCardEmailGroupIds(int $card_id): array {
        try {
            $stmt = $this->db->prepare("SELECT email_group_id FROM card_email_groups WHERE card_id = ?");
            $stmt->bind_param('i', $card_id);
            $stmt->execute();
            return array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'email_group_id');
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getGroupNamesForCards(array $cardIds): array {
        if (empty($cardIds)) return [];
        try {
            $placeholders = implode(',', array_fill(0, count($cardIds), '?'));
            $stmt = $this->db->prepare(
                "SELECT ceg.card_id, eg.group_name
                 FROM card_email_groups ceg
                 JOIN email_groups eg ON eg.id = ceg.email_group_id
                 WHERE ceg.card_id IN ($placeholders) AND eg.status = 'active'
                 ORDER BY ceg.card_id, eg.group_name"
            );
            $stmt->bind_param(str_repeat('i', count($cardIds)), ...$cardIds);
            $stmt->execute();
            $map = [];
            foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
                $map[$row['card_id']][] = $row['group_name'];
            }
            return $map;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getGroupNamesForSection(int $section_id): array {
        try {
            $stmt = $this->db->prepare(
                "SELECT c.card_id, eg.group_name
                 FROM cards c
                 JOIN card_email_groups ceg ON ceg.card_id = c.card_id
                 JOIN email_groups eg ON eg.id = ceg.email_group_id
                 WHERE c.section_id = ? AND eg.status = 'active'
                 ORDER BY c.card_id, eg.group_name"
            );
            $stmt->bind_param('i', $section_id);
            $stmt->execute();
            $map = [];
            foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
                $map[$row['card_id']][] = $row['group_name'];
            }
            return $map;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getCardById($id) {
        $query = "SELECT * FROM cards WHERE card_id = ?";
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
            return "No card found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function getCardByUUId($id) {
        $query = "SELECT * FROM cards WHERE card_uuid = ?";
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
            return "No card found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function getPaginatedCards($section_id, $limit, $offset, $search = '', $timeframe = '', $product_id = null, $email_group_id = null) {
        $now    = gmdate('Y-m-d H:i:s');
        $where  = "section_id = ? AND status IN ('active','inactive') AND (publish_date IS NULL OR publish_date <= ?)";
        $params = [$section_id, $now];
        $types  = 'is';

        if (!empty($search)) {
            $like    = '%' . $search . '%';
            $where  .= " AND (card_title LIKE ? OR card_description LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $types   .= 'ss';
        }

        $where .= $this->timeframeClause($timeframe);

        if (!empty($product_id)) {
            $where  .= " AND EXISTS (SELECT 1 FROM card_products cp WHERE cp.card_id = cards.card_id AND cp.product_id = ?)";
            $params[] = $product_id;
            $types   .= 'i';
        }

        if (!empty($email_group_id)) {
            $where  .= " AND EXISTS (SELECT 1 FROM card_email_groups ceg WHERE ceg.card_id = cards.card_id AND ceg.email_group_id = ?)";
            $params[] = $email_group_id;
            $types   .= 'i';
        }

        $params[] = $limit;
        $params[] = $offset;
        $types   .= 'ii';

        $stmt = $this->db->prepare("SELECT * FROM cards WHERE $where ORDER BY custom_sort, card_id LIMIT ? OFFSET ?");
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countCards($section_id, $search = '', $timeframe = '', $product_id = null, $email_group_id = null) {
        $now    = gmdate('Y-m-d H:i:s');
        $where  = "section_id = ? AND status IN ('active','inactive') AND (publish_date IS NULL OR publish_date <= ?)";
        $params = [$section_id, $now];
        $types  = 'is';

        if (!empty($search)) {
            $like    = '%' . $search . '%';
            $where  .= " AND (card_title LIKE ? OR card_description LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $types   .= 'ss';
        }

        $where .= $this->timeframeClause($timeframe);

        if (!empty($product_id)) {
            $where  .= " AND EXISTS (SELECT 1 FROM card_products cp WHERE cp.card_id = cards.card_id AND cp.product_id = ?)";
            $params[] = $product_id;
            $types   .= 'i';
        }

        if (!empty($email_group_id)) {
            $where  .= " AND EXISTS (SELECT 1 FROM card_email_groups ceg WHERE ceg.card_id = cards.card_id AND ceg.email_group_id = ?)";
            $params[] = $email_group_id;
            $types   .= 'i';
        }

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM cards WHERE $where");
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_row()[0];
    }

    private function timeframeClause($timeframe) {
        switch ($timeframe) {
            case 'month':   return " AND YEAR(card_added) = YEAR(NOW()) AND MONTH(card_added) = MONTH(NOW())";
            case 'quarter': return " AND YEAR(card_added) = YEAR(NOW()) AND QUARTER(card_added) = QUARTER(NOW())";
            case 'year':    return " AND YEAR(card_added) = YEAR(NOW())";
            default:        return '';
        }
    }

    /**
     * Get product dropdown options for filtering
     * @return array List of products with id and name
     */
    public function getProductsForFilter() {
        $query = "SELECT product_id, product_name FROM products ORDER BY product_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get email groups dropdown options for filtering
     * @return array List of email groups with id and name
     */
    public function getEmailGroupsForFilter() {
        $query = "SELECT id, group_name FROM email_groups WHERE status = 'active' ORDER BY group_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function updateCard($card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $uuid, $display_on_home = null, $product_id = null, $publish_date = null, $archive_date = null, $auto_notify = 0) {
        $query = 'UPDATE cards SET card_title = ?, card_description = ?, card_link = ?, card_video = ?, card_image = ?, card_text = ?, content_type = ?, open_new_tab = ?, enable_multiple_links = ?, product_id = ?';

        if ($display_on_home !== null) {
            $query .= ', display_on_home = ?';
        }

        $query .= ', publish_date = ?, archive_date = ?, auto_notify = ? WHERE card_uuid = ?';
        $stmt = $this->db->prepare($query);

        if ($stmt === false) {
            return "MySQL prepare error: " . $this->db->error;
        }

        if ($display_on_home !== null) {
            $stmt->bind_param('sssssssiiiissis', $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $product_id, $display_on_home, $publish_date, $archive_date, $auto_notify, $uuid);
        } else {
            $stmt->bind_param('sssssssiiissis', $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $product_id, $publish_date, $archive_date, $auto_notify, $uuid);
        }

        if (!$stmt->execute()) {
            return "MySQL execute error: " . $stmt->error;
        }
        if ($stmt->affected_rows === 0) {
            return "No changes were made. Card not updated.";
        }
        return "Card updated successfully!";
    }

    public function deleteCard($id) {
        $status = 'deleted';
        $query = 'UPDATE cards SET status = ? WHERE card_uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }

    public function sortCard($order) {
        if(isset($_GET['order'])) {
            foreach ($_GET['order'] as $item) {
                $id = $item['id'];
                $position = $item['position'];

                $query = 'UPDATE cards SET custom_sort = ? WHERE card_id = ?';
                $stmt = $this->db->prepare($query);
                $stmt->bind_param('ss', $position, $id);
                if (!$stmt->execute()) {
                    echo "MySQL execute error: " . $stmt->error;
                }
                if ($stmt->affected_rows === 0) {
                    echo "No changes were made. Card not updated.";
                }
                echo "Card updated successfully!";
            }
        }

    }

    /**
     * Fetch all active news cards published in a given month.
     * Used by the Monthly Digest feature.
     *
     * @param int $section_id  The news section id (19).
     * @param int $year        Four-digit year.
     * @param int $month       Month number (1–12).
     * @return array
     */
    public function getNewsForMonth($section_id, $year, $month, $email_group_id = null) {
        $query = "SELECT c.*
                  FROM cards c
                  WHERE c.section_id = ? AND c.status = 'active'
                    AND YEAR(c.card_added) = ? AND MONTH(c.card_added) = ?";

        if ($email_group_id !== null) {
            $query .= " AND EXISTS (SELECT 1 FROM card_email_groups ceg WHERE ceg.card_id = c.card_id AND ceg.email_group_id = ?)";
        }

        $query .= " ORDER BY c.custom_sort, c.card_id";
        $stmt = $this->db->prepare($query);

        if ($email_group_id !== null) {
            $stmt->bind_param('iiii', $section_id, $year, $month, $email_group_id);
        } else {
            $stmt->bind_param('iii', $section_id, $year, $month);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function toggleHomeDisplay($card_uuid, $display_value) {
        $query = 'UPDATE cards SET display_on_home = ? WHERE card_uuid = ?';
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            return false;
        }
        $stmt->bind_param('is', $display_value, $card_uuid);
        return $stmt->execute();
    }

    public function addPendingCard($section_id, $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $product_id, $publish_date, $archive_date, $submitter_name, $submitter_email) {
        $uuid         = Uuid::uuid4()->toString();
        $current_date = date('Y-m-d H:i:s');
        $status       = 'pending';
        $added_by     = 0;

        $query = 'INSERT INTO cards (section_id, card_uuid, card_title, card_description, card_link, card_video, card_image, card_text, content_type, open_new_tab, enable_multiple_links, product_id, card_added, added_by, publish_date, archive_date, status, submitter_name, submitter_email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt  = $this->db->prepare($query);

        if ($stmt === false) {
            error_log('MySQL prepare error in addPendingCard: ' . $this->db->error);
            return false;
        }

        $stmt->bind_param('issssssssiiisssssss', $section_id, $uuid, $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $product_id, $current_date, $added_by, $publish_date, $archive_date, $status, $submitter_name, $submitter_email);

        if (!$stmt->execute()) {
            error_log('MySQL execute error in addPendingCard: ' . $stmt->error);
            return false;
        }

        return (int)$this->db->insert_id;
    }

    public function getPendingCards($section_id) {
        $stmt = $this->db->prepare(
            "SELECT c.*, p.product_name
             FROM cards c
             LEFT JOIN products p ON p.product_id = c.product_id
             WHERE c.section_id = ? AND c.status = 'pending'
             ORDER BY c.card_added DESC"
        );
        $stmt->bind_param('i', $section_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getRejectedCards($section_id) {
        $stmt = $this->db->prepare(
            "SELECT c.*, p.product_name
             FROM cards c
             LEFT JOIN products p ON p.product_id = c.product_id
             WHERE c.section_id = ? AND c.status = 'rejected'
             ORDER BY c.card_updated DESC"
        );
        $stmt->bind_param('i', $section_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countPendingCards($section_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM cards WHERE section_id = ? AND status = 'pending'");
        $stmt->bind_param('i', $section_id);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_row()[0];
    }

    public function approveCard($uuid) {
        $stmt = $this->db->prepare("UPDATE cards SET status = 'active' WHERE card_uuid = ?");
        if ($stmt === false) return false;
        $stmt->bind_param('s', $uuid);
        return $stmt->execute();
    }

    public function rejectCard($uuid) {
        $stmt = $this->db->prepare("UPDATE cards SET status = 'rejected' WHERE card_uuid = ?");
        if ($stmt === false) return false;
        $stmt->bind_param('s', $uuid);
        return $stmt->execute();
    }
}
