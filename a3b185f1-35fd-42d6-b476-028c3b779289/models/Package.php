<?php
require_once __DIR__ . '/../../vendor/autoload.php'; // Move up two directories
use Ramsey\Uuid\Uuid;

class Package {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllPackages($limit = 6, $offset = 0, $productIds = [], $serviceIds = [], $types = [], $search = '') {
        $where = "p.package_status = 'active'";
    
        // Apply filters for product, type, and service
        if (!empty($productIds)) {
            $in = implode(',', array_map('intval', $productIds));
            $where .= " AND p.package_product IN ($in)";
        }
    
        if (!empty($types)) {
            $escapedTypes = array_map([$this->db, 'real_escape_string'], $types);
            $in = "'" . implode("','", $escapedTypes) . "'";
            $where .= " AND p.package_brand IN ($in)";
        }
    
        if (!empty($serviceIds)) {
            $in = implode(',', array_map('intval', $serviceIds));
            $where .= " AND sp.service_id IN ($in)";
        }

        $having = '';
        if (!empty($search)) {
            $safeSearch = $this->db->real_escape_string($search);
            $having = "HAVING (
                p.package_name LIKE '%$safeSearch%' OR
                pr.product_name LIKE '%$safeSearch%' OR
                b.brand_name LIKE '%$safeSearch%' OR
                b.brand_description LIKE '%$safeSearch%' OR
                services LIKE '%$safeSearch%' OR
                service_ids LIKE '%$safeSearch%'
            )";
        }

        
        if($limit == 0) {
            $limitsql = '';
        } else {
            $limitsql = 'LIMIT ' . $offset . ','. $limit;
        }
    
        $query = "
            SELECT 
                p.*,
                pr.product_name, pr.logo,
                b.brand_name, b.brand_description,
                GROUP_CONCAT(sg.service_name ORDER BY sg.service_name SEPARATOR ', ') AS services,
                GROUP_CONCAT(sg.service_id ORDER BY sg.service_name SEPARATOR ',') AS service_ids
            FROM packages p
            JOIN products pr ON p.package_product = pr.product_id
            JOIN brands b ON p.package_brand = b.brand_id
            LEFT JOIN service_package sp ON p.package_id = sp.package_id AND sp.sp_status = 'active'
            LEFT JOIN service_group sg ON sp.service_id = sg.service_id AND sg.service_status = 'active'
            WHERE $where
            GROUP BY p.package_id
            $having
            ORDER BY p.package_id
            $limitsql
        ";
    
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }    

    public function countAllPackages($productIds = [], $serviceIds = [], $types = [], $search = '') {
        $where = "p.package_status = 'active'";
    
        if (!empty($productIds)) {
            $in = implode(',', array_map('intval', $productIds));
            $where .= " AND p.package_product IN ($in)";
        }
    
        if (!empty($types)) {
            $escapedTypes = array_map([$this->db, 'real_escape_string'], $types);
            $in = "'" . implode("','", $escapedTypes) . "'";
            $where .= " AND p.package_brand IN ($in)";
        }
    
        if (!empty($serviceIds)) {
            $in = implode(',', array_map('intval', $serviceIds));
            $where .= " AND EXISTS (
                SELECT 1 FROM service_package sp
                WHERE sp.package_id = p.package_id
                  AND sp.service_id IN ($in)
                  AND sp.sp_status = 'active'
            )";
        }
    
        // Search filter
        $having = '';
        if (!empty($search)) {
            $safeSearch = $this->db->real_escape_string($search);
            $having = "HAVING (
                p.package_name LIKE '%$safeSearch%' OR
                pr.product_name LIKE '%$safeSearch%' OR
                b.brand_name LIKE '%$safeSearch%' OR
                b.brand_description LIKE '%$safeSearch%' OR
                services LIKE '%$safeSearch%'
            )";
        }
    
        $query = "
            SELECT COUNT(*) AS total FROM (
                SELECT p.package_id,
                       p.package_name,
                       pr.product_name,
                       b.brand_name,
                       b.brand_description,
                       GROUP_CONCAT(sg.service_name ORDER BY sg.service_name SEPARATOR ', ') AS services
                FROM packages p
                JOIN products pr ON p.package_product = pr.product_id
                JOIN brands b ON p.package_brand = b.brand_id
                LEFT JOIN service_package sp ON p.package_id = sp.package_id AND sp.sp_status = 'active'
                LEFT JOIN service_group sg ON sp.service_id = sg.service_id AND sg.service_status = 'active'
                WHERE $where
                GROUP BY p.package_id
                $having
            ) AS filtered
        ";
    
        $result = $this->db->query($query);
        $row = $result->fetch_assoc();
    
        return $row['total'] ?? 0;
    }    

    public function getPackageByUUId($id) {
        $status = 'active';
        $query = "
            SELECT 
                p.*,
                pr.product_name, pr.logo,
                b.brand_name, b.brand_description,
                GROUP_CONCAT(sg.service_name ORDER BY sg.service_name SEPARATOR ', ') AS services,
                GROUP_CONCAT(sg.service_id ORDER BY sg.service_name SEPARATOR ',') AS service_ids,
                GROUP_CONCAT(CASE WHEN m.member_type = 'accountable leader' THEN CONCAT(m.member_name, ' - ', m.member_id) END ORDER BY m.member_name SEPARATOR ', ') AS accountable_leader_details,
                GROUP_CONCAT(CASE WHEN m.member_type = 'pm' THEN CONCAT(m.member_name, ' - ', m.member_id) END ORDER BY m.member_name SEPARATOR ', ') AS pm_details,
                GROUP_CONCAT(CASE WHEN m.member_type = 'pmo owner' THEN CONCAT(m.member_name, ' - ', m.member_id) END ORDER BY m.member_name SEPARATOR ', ') AS pmo_owner_details,
                GROUP_CONCAT(CASE WHEN m.member_type = 'consulting owner' THEN CONCAT(m.member_name, ' - ', m.member_id) END ORDER BY m.member_name SEPARATOR ', ') AS consulting_owner_details
            FROM packages p
            JOIN products pr ON p.package_product = pr.product_id
            JOIN brands b ON p.package_brand = b.brand_id
            LEFT JOIN service_package sp ON p.package_id = sp.package_id AND sp.sp_status = ?
            LEFT JOIN service_group sg ON sp.service_id = sg.service_id AND sg.service_status = ?
            LEFT JOIN members_package mp ON p.package_id = mp.package_id
            LEFT JOIN members m ON mp.member_id = m.member_id
            WHERE p.package_status = ? AND p.package_uuid = ?
            GROUP BY 
                p.package_id, p.package_name, pr.product_name, b.brand_name
            ORDER BY p.package_id;
        ";

        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
        $stmt->bind_param('ssss', $status, $status, $status, $id);
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            return "No package found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    

    public function addPackage($name, $product, $brand, $service_package, $package_artefact, $package_flyer, $leader, $pmo, $consultant) {
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $service_package = isset($service_package) ? $service_package : [];

        // Add error handling
        try {
            $query = 'INSERT INTO packages (package_uuid, package_name, package_product, package_brand, package_added, added_by, package_artefact, package_flyer) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
            $stmt = $this->db->prepare($query);
            if ($stmt === false) {
                throw new Exception('Prepare failed: ' . $this->db->error);
            }
            
            $stmt->bind_param('ssiisiss', $uuid, $name, $product, $brand, $current_date, $userid, $package_artefact, $package_flyer);

            if (!$stmt->execute()) {
                throw new Exception('Execute failed: ' . $stmt->error);
            }

            $package_id = $this->db->insert_id;

            // Handle service packages
            if (!empty($service_package)) {
                $sp_stmt = $this->db->prepare('INSERT INTO service_package (service_id, package_id, sp_added, added_by) VALUES (?, ?, ?, ?)');
                if ($sp_stmt === false) {
                    throw new Exception('Prepare failed: ' . $this->db->error);
                }
                
                foreach ($service_package as $sg) {
                    $sp_stmt->bind_param('iisi', $sg, $package_id, $current_date, $userid);
                    if (!$sp_stmt->execute()) {
                        throw new Exception('Execute failed: ' . $sp_stmt->error);
                    }
                }
                $sp_stmt->close();
            }       

            // Handle members
            $this->handlePackageMembers($leader, 'accountable leader', $current_date, $userid, $package_id);
            $this->handlePackageMembers($pmo, 'pmo owner', $current_date, $userid, $package_id);
            $this->handlePackageMembers($consultant, 'consulting owner', $current_date, $userid, $package_id);

            return $uuid;
        } catch (Exception $e) {
            error_log('Package add error: ' . $e->getMessage());
            throw $e; 
        }
    }

    // Helper method to handle member associations
    private function handlePackageMembers($members, $member_type, $current_date, $userid, $package_id) {
        if (!empty($members)) {
            foreach ($members as $value) {
                $this->insertMemberAndPackage($member_type, $value, $current_date, $userid, $package_id);
            }
        }
    }

    public function updatePackage($uuid, $name, $product, $brand, $service_package, $package_artefact, $package_flyer, $leader, $pmo, $consultant) {
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s');
    
        // Update package by UUID
        $query = 'UPDATE packages 
                  SET package_name = ?, 
                      package_product = ?, 
                      package_brand = ?, 
                      package_artefact = ?, 
                      package_flyer = ? 
                  WHERE package_uuid = ?';
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('siisss', $name, $product, $brand, $package_artefact, $package_flyer, $uuid);
    
        if ($stmt->execute()) {
            // Get the package_id from the UUID
            $id_query = $this->db->prepare("SELECT package_id FROM packages WHERE package_uuid = ?");
            $id_query->bind_param('s', $uuid);
            $id_query->execute();
            $result = $id_query->get_result();
            $row = $result->fetch_assoc();
            $package_id = $row['package_id'] ?? null;
            $id_query->close();
    
            if ($package_id) {
                // Delete old service_package links
                $this->db->query("DELETE FROM service_package WHERE package_id = " . intval($package_id));
    
                // Insert new service_package links
                if (!empty($service_package)) {
                    $sp_stmt = $this->db->prepare('INSERT INTO service_package (service_id, package_id, sp_added, added_by) VALUES (?, ?, ?, ?)');
                    foreach ($service_package as $sg) {
                        $sp_stmt->bind_param('iisi', $sg, $package_id, $current_date, $userid);
                        $sp_stmt->execute();
                    }
                    $sp_stmt->close();
                }
                // Delete old members
                $this->db->query("DELETE FROM members_package WHERE package_id = " . intval($package_id));
                
                if (!empty($leader)) {
                    foreach ($leader as $value) {
                        $this->insertMemberAndPackage('accountable leader', $value, $current_date, $userid, $package_id);
                    }
                }
              //if (!empty($pm)) {
              //    foreach ($pm as $value) {
              //        $this->insertMemberAndPackage('pm', $value, $current_date, $userid, $package_id);
              //    }
              //}
                if (!empty($pmo)) {
                    foreach ($pmo as $value) {
                        $this->insertMemberAndPackage('pmo owner', $value, $current_date, $userid, $package_id);
                    }
                }
                if (!empty($consultant)) {
                    foreach ($consultant as $value) {
                        $this->insertMemberAndPackage('consulting owner', $value, $current_date, $userid, $package_id);
                    }
                }
                return "Package updated.";
            } else {
                return "Package not found.";
            }
        } else {
            die('MySQL execute error: ' . $stmt->error);
        }
    }
    
    public function deletePackage($id) {
        $status = 'deleted';
        $query = 'UPDATE packages SET package_status = ? WHERE package_uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }

    public function getPackagesByServiceProductBrand($service_id, $product_id, $brand_id) {
        $status = 'active';
        $query = "
            SELECT DISTINCT p.package_uuid, p.package_id, p.package_name
            FROM packages p
            JOIN service_package sp ON p.package_id = sp.package_id
            WHERE sp.service_id = ?
              AND p.package_product = ?
              AND p.package_brand = ?
              AND sp.sp_status = ?
              AND p.package_status = ?
        ";
    
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
    
        $stmt->bind_param('iiiss', $service_id, $product_id, $brand_id, $status, $status);
    
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
    
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return "No packages found";
        }
    
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getMember($name, $type='owner') {
        $output = []; // Initialize the output array
        
        $query = "SELECT * FROM members WHERE member_name LIKE CONCAT('%', ?, '%') AND member_type = ? ORDER BY member_name ASC";
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
        $stmt->bind_param('ss', $name, $type);
    
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
        
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            $output[] = ['id' => $name, 'text' => $name];
        }

        while ($row = $result->fetch_assoc()) {
            $output[] = ['id' => $row['member_id'], 'text' => $row['member_name']];
        }
        echo json_encode($output);  
    }

    public function getMemberByType($type) {
        $query = "SELECT * FROM members WHERE member_type = ?";
        $stmt = $this->db->prepare($query);
        if ($stmt === false) {
            die('MySQL prepare error: ' . $this->db->error);
        }
        $stmt->bind_param('s', $type);
        if (!$stmt->execute()) {
            die('MySQL execute error: ' . $stmt->error);
        }
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return "";
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertMemberAndPackage($member_type, $value, $current_date, $userid, $package_id) {
        // Check if the member already exists or is a new member
        if (is_numeric($value) && intval($value) == $value) {
            // Existing member
            $member_id = $value;
        } else {
            // New member
            $member_stmt = $this->db->prepare('INSERT INTO members (member_name, member_type, member_added, added_by) VALUES (?, ?, ?, ?)');
            $member_stmt->bind_param('sssi', $value, $member_type, $current_date, $userid);
            if ($member_stmt->execute()) {
                $member_id = $this->db->insert_id;
            } else {
                die('MySQL execute error: ' . $member_stmt->error);
            }
        }
    
        // Associate the member with the package
        $mp_stmt = $this->db->prepare('INSERT INTO members_package (member_id, package_id, mp_added, added_by) VALUES (?, ?, ?, ?)');
        $mp_stmt->bind_param('iisi', $member_id, $package_id, $current_date, $userid);
        $mp_stmt->execute();
    }
}
