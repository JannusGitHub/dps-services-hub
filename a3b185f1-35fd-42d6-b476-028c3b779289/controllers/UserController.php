<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $db;
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);
    }

    public function getUserModel() {
        return $this->userModel;
    }

    public function listUsers() {
        if (!isset($_SESSION['user'])) {  
            header('Location: index.php');
            exit();
        }
        if ($_SESSION['user']['usertype'] !== 'admin') {
            header('Location: index.php?action=accessDenied');
            exit();
        }
        $users = $this->userModel->getAllUsers();
        include 'views/users.php';
    }

    // Login method with hashed password verification
    public function login($username, $password) {
        $user = $this->userModel->login($username, $password);

        if ($user) {
            // Store user data in session
            //$_SESSION['user'] = $user;
            
            // Handle "Remember Me" functionality
            if (isset($_POST['remember_me'])) {
                $cookie_expiry = time() + (30 * 24 * 60 * 60); // 30 days
                setcookie('remember_username', $username, [
                    'expires' => $cookie_expiry,
                    'path' => '/',
                    'secure' => isset($_SERVER['HTTPS']),
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            } else {
                // Clear the cookie if "Remember Me" is not checked
                setcookie('remember_username', '', [
                    'expires' => time() - 3600,
                    'path' => '/'
                ]);
            }
            return $user;
        }        
        return false;
    }

    // Additional functionality to check user type
    public function checkUserAccess($requiredUsertype) {
        if ($_SESSION['user']['usertype'] !== $requiredUsertype) {
            header('Location: index.php?action=accessDenied');
            exit();
        }
    }

    public function addUser($username, $password, $usertype) {
        $this->userModel->addUser($username, $password, $usertype);
        header('Location: index.php?action=users&notif=add');
    }

    public function editUser($id) {
        $users = $this->userModel->getAllUsers();
        $user = $this->userModel->getUserByUUId($id);
        include 'views/users.php';
    }

    public function updateUser($username, $password, $usertype, $id) {
        if (isset($_POST['username'])) {
            $updateResult = $this->userModel->updateUser($username, $password, $usertype, $id);
            header('Location: index.php?action=users&notif=update');
        }
    }

    public function deleteUser($id) {
        $this->userModel->deleteUser($id);
        header('Location: index.php?action=users&notif=deleted');
    }

    public function deactivateUser($id) {
        $this->userModel->deactivateUser($id);
        header('Location: index.php?action=users&notif=deactivated');
    }
    
    public function activateUser($id) {
        $this->userModel->activateUser($id);
        header('Location: index.php?action=users&notif=activated');
    }
}
