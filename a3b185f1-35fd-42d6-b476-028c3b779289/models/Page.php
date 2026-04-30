<?php
use Ramsey\Uuid\Uuid;
class Page {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllPages() {
        $query = 'SELECT * FROM pages WHERE page_id NOT IN (1,2)';
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getPageById($id) {
        $query = "SELECT * FROM pages WHERE page_id = ?";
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
            return "No page found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function getPageByUUId($id) {
        $query = "SELECT * FROM pages WHERE page_uuid = ?";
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
            return "No page found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function addPage($page_title, $page_leadtext, $page_description, $page_banner, $page_iframe) {
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $query = 'INSERT INTO pages (page_uuid, page_title, page_description, page_leadtext, page_banner, page_iframe, page_added, added_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sssssssi', $uuid, $page_title, $page_description, $page_leadtext, $page_banner, $page_iframe, $current_date, $userid);
        return $stmt->execute();
    }

    public function updatePage($name, $description, $banner, $iframe, $page_id) {
        $query = 'UPDATE pages SET page_title = ?, page_description = ?, page_banner = ?, page_iframe = ? WHERE page_id = ?';
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            return "MySQL prepare error: " . $this->db->error;
        }
        $stmt->bind_param('ssssi', $name, $description, $banner, $iframe, $page_id);
        if (!$stmt->execute()) {
            return "MySQL execute error: " . $stmt->error;
        }
        if ($stmt->affected_rows === 0) {
            return "No changes were made. Page not updated.";
        }
    
        return "Page updated successfully!";
    }
}
