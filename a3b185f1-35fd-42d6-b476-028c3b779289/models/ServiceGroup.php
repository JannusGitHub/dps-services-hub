<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Ramsey\Uuid\Uuid;

class ServiceGroup {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllServiceGroup($status='active') {
        $query = "SELECT * FROM service_group WHERE service_status = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $status);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getServiceGroupByUUId($id) {
        $query = "SELECT * FROM service_group WHERE service_uuid = ?";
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
            return "No Service Group found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function getServiceGroupById($id) {
        $query = "SELECT * FROM service_group WHERE service_id = ?";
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
            return "No Service Group found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function addServiceGroup($service_name, $service_description) {
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $query = 'INSERT INTO service_group (service_uuid, service_name, service_description, service_added, added_by) VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssssi', $uuid, $service_name, $service_description, $current_date, $userid);
        return $stmt->execute();
    }

    public function updateServiceGroup($name, $description, $uuid) {
        $query = 'UPDATE service_group SET service_name = ?, service_description = ? WHERE service_uuid = ?';
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            return "MySQL prepare error: " . $this->db->error;
        }
        $stmt->bind_param('sss', $name, $description, $uuid);
        if (!$stmt->execute()) {
            return "MySQL execute error: " . $stmt->error;
        }
        if ($stmt->affected_rows === 0) {
            return "No changes were made. Brand not updated.";
        }

        return "Service Group updated successfully!";
    }

    public function deleteServiceGroup($id) {
        $status = 'deleted';
        $query = 'UPDATE service_group SET service_status = ? WHERE service_uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }

    
    public function getServicesWithPackages() {
        $status = 'active';
        $query = "
            SELECT DISTINCT sg.service_id, sg.service_name, sg.service_description
            FROM service_group sg
            JOIN service_package sp ON sg.service_id = sp.service_id
            JOIN packages p ON sp.package_id = p.package_id
            WHERE sg.service_status = ?
              AND sp.sp_status = ?
              AND p.package_status = ?
        ";
    
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
    
        $stmt->bind_param('sss', $status, $status, $status);
    
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
    
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return "No services found";
        }
    
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
