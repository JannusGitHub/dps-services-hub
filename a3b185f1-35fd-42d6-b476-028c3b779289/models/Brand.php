<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Ramsey\Uuid\Uuid;

class Brand {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllBrands() {
        $query = 'SELECT * FROM brands WHERE brand_status = "active" ORDER BY brand_name';
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBrandByUUId($id) {
        $query = "SELECT * FROM brands WHERE brand_uuid = ?";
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
            return "No brand found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function addBrand($name, $description) {
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $query = 'INSERT INTO brands (brand_uuid, brand_name, brand_description, brand_added, added_by) VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssssi', $uuid, $name, $description, $current_date, $userid);
        return $stmt->execute();
    }

    public function updateBrand($name, $description, $uuid) {
        $query = 'UPDATE brands SET brand_name = ?, brand_description = ? WHERE brand_uuid = ?';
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
    
        return "Brand updated successfully!";
    }

    public function deleteBrand($id) {
        $status = 'deleted';
        $query = 'UPDATE brands SET brand_status = ? WHERE brand_uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }

    public function getBrandsByService($service_id) {
        $status = 'active';
        $query = "
            SELECT DISTINCT b.brand_id, b.brand_name, b.brand_description
            FROM brands b
            JOIN packages p ON b.brand_id = p.package_brand
            JOIN service_package sp ON p.package_id = sp.package_id
            WHERE sp.service_id = ? 
              AND sp.sp_status = ? 
              AND p.package_status = ? 
              AND b.brand_status = ?
        ";
    
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
    
        $stmt->bind_param('isss', $service_id, $status, $status, $status);
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
    
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return "No brands found";
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBrandsByServiceAndProduct($service_id, $product_id) {
        $status = 'active';
        $query = "
            SELECT DISTINCT b.brand_id, b.brand_name, b.brand_description
            FROM brands b
            JOIN packages p ON b.brand_id = p.package_brand
            JOIN products pr ON pr.product_id = p.package_product
            JOIN service_package sp ON p.package_id = sp.package_id
            WHERE sp.service_id = ? 
              AND pr.product_id = ?
              AND sp.sp_status = ? 
              AND p.package_status = ? 
              AND b.brand_status = ?
        ";
    
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
    
        $stmt->bind_param('iisss', $service_id, $product_id, $status, $status, $status);
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
    
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return "No brands found";
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    } 
}
