<?php
class AppSettings {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function get(string $key, $default = null) {
        $stmt = $this->db->prepare("SELECT setting_value FROM app_settings WHERE setting_key = ?");
        if (!$stmt) return $default;
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? $row['setting_value'] : $default;
    }

    public function set(string $key, $value): bool {
        $v = (string)$value;
        $stmt = $this->db->prepare(
            "INSERT INTO app_settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
        );
        if (!$stmt) return false;
        $stmt->bind_param('ss', $key, $v);
        return $stmt->execute();
    }

    public function getAll(): array {
        $result = $this->db->query("SELECT * FROM app_settings ORDER BY setting_key");
        if (!$result) return [];
        $out = [];
        while ($row = $result->fetch_assoc()) {
            $out[$row['setting_key']] = $row['setting_value'];
        }
        return $out;
    }
}
