<?php
use Ramsey\Uuid\Uuid;
class Section {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllCard($limit='') {
        if($limit){
            $query = 'SELECT * FROM card WHERE status = "active" ORDER BY custom_sort, card_id LIMIT ' . $limit;
        } else {
            $query = 'SELECT * FROM card WHERE status = "active" ORDER BY custom_sort, card_id';
        }
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function addSection($card_title) {
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $query = 'INSERT INTO page_sections (section_uuid, section_title, section_added, added_by) VALUES (?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssss', $uuid, $card_title, $current_date, $userid);
        return $stmt->execute();
    }

    public function getSectionByUUId($id) {
        $query = "SELECT * FROM card WHERE card_uuid = ?";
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

    public function getSectionById($id) {
        $query = "SELECT * FROM page_sections WHERE section_id = ?";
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
            return "No section found with ID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function updateSection($section_title, $section_description, $section_image, $uuid) {
        $query = 'UPDATE page_sections SET section_title = ?, section_description = ?, section_image = ? WHERE section_id = ?';
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            return "MySQL prepare error: " . $this->db->error;
        }
        $stmt->bind_param('ssss', $section_title, $section_description, $section_image, $uuid);
        if (!$stmt->execute()) {
            return "MySQL execute error: " . $stmt->error;
        }
        if ($stmt->affected_rows === 0) {
            return "No changes were made. Section not updated.";
        }
        return "Section updated successfully!";
    }

    public function deleteCard($id) {
        $status = 'deleted';
        $query = 'UPDATE card SET status = ? WHERE card_uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }

    public function sortCard($order) {
        if(isset($_GET['order'])) {
            foreach ($_GET['order'] as $item) {
                $id = $item['id'];
                $position = $item['position'];

                $query = 'UPDATE card SET custom_sort = ? WHERE card_id = ?';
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
}
