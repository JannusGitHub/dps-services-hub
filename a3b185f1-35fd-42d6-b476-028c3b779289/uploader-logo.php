<?php
$uploadDir = __DIR__ . '/../logos/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];

    $maxFileSize = 2 * 1024 * 1024; // 2MB
    if ($file['size'] > $maxFileSize) {
        die(json_encode(["error" => "File too large. Max size is 2MB."]));
    }

    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    if (!in_array(mime_content_type($file['tmp_name']), $allowedTypes)) {
        die(json_encode(["error" => "Invalid file type."]));
    }

    $safeName = uniqid() . '_' . basename($file['name']);
    $destination = $uploadDir . $safeName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        exec('icacls ' . escapeshellarg($destination) . ' /inheritance:e /grant "IIS_IUSRS:(R)"');
        echo json_encode(["success" => true, "file" => $safeName]);
    } else {
        echo json_encode(["error" => "Upload failed."]);
    }
}
?>
