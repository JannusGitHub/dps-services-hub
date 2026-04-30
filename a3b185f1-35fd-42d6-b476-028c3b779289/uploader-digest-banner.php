<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require_once __DIR__ . '/../vendor/autoload.php';
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$db = new mysqli(
    $_ENV['DB_HOST'] ?? 'localhost',
    $_ENV['DB_USER'] ?? 'root',
    $_ENV['DB_PASS'] ?? '',
    $_ENV['DB_NAME'] ?? ''
);
$db->set_charset('utf8mb4');

$uploadDir = __DIR__ . '/../images/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['error' => 'Upload error code: ' . $file['error']]);
        exit();
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['error' => 'File too large. Max 2 MB.']);
        exit();
    }

    $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array(mime_content_type($file['tmp_name']), $allowed, true)) {
        echo json_encode(['error' => 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP.']);
        exit();
    }

    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'digest_banner.' . $ext;
    $dest     = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        // Grant IIS read permission (Windows/XAMPP)
        @exec('icacls ' . escapeshellarg($dest) . ' /inheritance:e /grant "IIS_IUSRS:(R)"');

        $stmt = $db->prepare(
            "INSERT INTO app_settings (setting_key, setting_value)
             VALUES ('digest_banner_filename', ?)
             ON DUPLICATE KEY UPDATE setting_value = ?"
        );
        $stmt->bind_param('ss', $filename, $filename);
        $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => true, 'file' => $filename]);
    } else {
        $err = error_get_last();
        echo json_encode(['error' => 'Move failed: ' . ($err['message'] ?? 'Check folder permissions on /images/.')]);
    }
}
