<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Ramsey\Uuid\Uuid;

class User {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function updateLastLogin($userId) {
        try {
            $query = 'UPDATE users SET last_login = NOW() WHERE user_id = ?';
            $stmt = $this->db->prepare($query);
            $stmt->bind_param('i', $userId);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            // Log the error but don't break the application
            error_log("Failed to update last login: " . $e->getMessage());
            return false;
        }
    }

    public function login($username, $password) {
        $query = 'SELECT * FROM users WHERE username = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
    
        $user = $result->fetch_assoc();
    
        if (!$user) {
            return null; // User not found
        }
    
        // Check account status first
        if ($user['user_status'] === 'deleted') {
            return ['error' => 'account_deleted', 'message' => 'Your account has been deleted. Please contact your administrator for assistance.'];
        }
        
        if ($user['user_status'] === 'inactive') {
            return ['error' => 'account_inactive', 'message' => 'Your account is currently inactive. Please contact your administrator to reactivate it.'];
        }
    
        if ($user && password_verify($password, $user['password'])) {
            // Update last login (will fail silently if column doesn't exist)
            $this->updateLastLogin($user['user_id']);
            
            // Add current timestamp to session even if DB update fails
            $user['last_login'] = date('Y-m-d H:i:s');
            return $user;
        }
        
        return null;
    }

    public function getUserByUsertype($usertype) {
        $query = 'SELECT * FROM users WHERE usertype = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $usertype);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllUsers() {
        $query = "SELECT user_id, uuid, username, 
                  REPEAT('*', 6) AS password,
                  usertype, user_status 
                  FROM users WHERE user_status IN ('active', 'inactive')";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserByUUId($id) {
        $query = "SELECT * FROM users WHERE uuid = ?";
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
            return "No User found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function getUserById($id) {
        $query = "SELECT * FROM users WHERE user_id = ?";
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
            return "No User found with UUID: " . $id;
        }
        return $result->fetch_assoc();
    }

    public function addUser($username, $password, $usertype) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $uuid = Uuid::uuid4()->toString();
        $userid = $_SESSION['user']['user_id'];
        $current_date = date('Y-m-d H:i:s', time());
        $query = 'INSERT INTO users (uuid, username, password, usertype, user_added, added_by) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        // $usertype = 'user';
        $stmt->bind_param('sssssi', $uuid, $username, $hashedPassword, $usertype, $current_date, $userid);
        return $stmt->execute();
    }

    public function updateUser($username, $password, $usertype, $id) {
        // No status parameter needed anymore
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $query = 'UPDATE users SET username = ?, password = ?, usertype = ? WHERE uuid = ?';
            $stmt = $this->db->prepare($query);
            $stmt->bind_param('ssss', $username, $hashedPassword, $usertype, $id);
        } else {
            $query = 'UPDATE users SET username = ?, usertype = ? WHERE uuid = ?';
            $stmt = $this->db->prepare($query);
            $stmt->bind_param('sss', $username, $usertype, $id);
        }
        $stmt->execute();
        header('Location: index.php?action=users&notif=update');
    }

    public function deleteUser($id) {
        $status = 'deleted';
        $query = 'UPDATE users SET user_status = ? WHERE uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }

    public function deactivateUser($id) {
        return $this->setUserStatus($id, 'inactive');
    }
    
    public function activateUser($id) {
        return $this->setUserStatus($id, 'active');
    }
    
    private function setUserStatus($id, $status) {
        $query = 'UPDATE users SET user_status = ? WHERE uuid = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $status, $id);
        return $stmt->execute();
    }
}
