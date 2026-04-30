<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Ramsey\Uuid\Uuid;

class Product {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllProducts() {
        $query = 'SELECT * FROM products ORDER BY product_name';
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProductByUUId($id) {
        $query = "SELECT * FROM products WHERE product_uuid = ?";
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
            return "No product found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function addProduct($name, $logo) {
        $uuid = Uuid::uuid4()->toString();
        $query = 'INSERT INTO products (product_uuid, product_name, logo) VALUES (?, ?, ?)';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sss', $uuid, $name, $logo);
        return $stmt->execute();
    }

    public function updateProduct($name, $logo, $uuid) {
        $query = 'UPDATE products SET product_name = ?, logo = ? WHERE product_uuid = ?';
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            return "MySQL prepare error: " . $this->db->error;
        }
        
        $stmt->bind_param('sss', $name, $logo, $uuid);
        if (!$stmt->execute()) {
            return "MySQL execute error: " . $stmt->error;
        }
        if ($stmt->affected_rows === 0) {
            return "No changes were made. Product not updated.";
        }
    
        return "Product updated successfully!";
    }

    public function deleteProduct($id) {
        $query = 'DELETE FROM products WHERE product_uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $id);
        return $stmt->execute();
    }

    //get all products that have service and package
    public function getProductService($service_id) {
        $status = 'active';
        $query = "SELECT DISTINCT pr.product_id, pr.product_name, pr.logo FROM products pr JOIN packages p ON pr.product_id = p.package_product JOIN service_package sp ON p.package_id = sp.package_id WHERE sp.service_id = ? AND sp.sp_status = ? AND p.package_status = ?"; 
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
        $stmt->bind_param('iss', $service_id, $status, $status);
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            return "No products found";
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProductByServiceAndBrand($service_id, $brand_id) {
        $status = 'active';
        $query = "
            SELECT DISTINCT pr.product_id, pr.product_name, pr.logo
            FROM products pr
            JOIN packages p ON pr.product_id = p.package_product
            JOIN brands b ON b.brand_id = p.package_brand
            JOIN service_package sp ON p.package_id = sp.package_id
            WHERE sp.service_id = ?
              AND b.brand_id = ?
              AND sp.sp_status = ?
              AND p.package_status = ?
              AND b.brand_status = ?
        ";
    
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
    
        $stmt->bind_param('iisss', $service_id, $brand_id, $status, $status, $status);
    
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
    
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return "No products found";
        }
    
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
}
