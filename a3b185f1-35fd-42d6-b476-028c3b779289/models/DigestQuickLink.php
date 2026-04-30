<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Ramsey\Uuid\Uuid;

class DigestQuickLink {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getActive(): array {
        $result = $this->db->query(
            "SELECT * FROM digest_quick_links WHERE status = 'active' ORDER BY col_side, sort_order, id"
        );
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll(): array {
        $result = $this->db->query(
            "SELECT * FROM digest_quick_links ORDER BY col_side, sort_order, id"
        );
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function add(array $data): bool {
        $uuid = Uuid::uuid4()->toString();
        $stmt = $this->db->prepare(
            "INSERT INTO digest_quick_links (uuid, title, description, cta_text, url, col_side, sort_order, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'active')"
        );
        if (!$stmt) return false;
        $sortOrder = (int)($data['sort_order'] ?? 0);
        $stmt->bind_param(
            'ssssssi',
            $uuid,
            $data['title'],
            $data['description'],
            $data['cta_text'],
            $data['url'],
            $data['col_side'],
            $sortOrder
        );
        return $stmt->execute();
    }

    public function update(string $uuid, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE digest_quick_links
             SET title = ?, description = ?, cta_text = ?, url = ?, col_side = ?, sort_order = ?, status = ?
             WHERE uuid = ?"
        );
        if (!$stmt) return false;
        $sortOrder = (int)($data['sort_order'] ?? 0);
        $stmt->bind_param(
            'sssssiss',
            $data['title'],
            $data['description'],
            $data['cta_text'],
            $data['url'],
            $data['col_side'],
            $sortOrder,
            $data['status'],
            $uuid
        );
        return $stmt->execute();
    }

    public function delete(string $uuid): bool {
        $stmt = $this->db->prepare("DELETE FROM digest_quick_links WHERE uuid = ?");
        if (!$stmt) return false;
        $stmt->bind_param('s', $uuid);
        return $stmt->execute();
    }

    public function reorder(array $items): bool {
        $stmt = $this->db->prepare(
            "UPDATE digest_quick_links SET col_side = ?, sort_order = ? WHERE uuid = ?"
        );
        if (!$stmt) return false;
        foreach ($items as $item) {
            $colSide   = ($item['col_side'] ?? 'left') === 'right' ? 'right' : 'left';
            $sortOrder = (int)($item['sort_order'] ?? 0);
            $uuid      = $item['uuid'] ?? '';
            $stmt->bind_param('sis', $colSide, $sortOrder, $uuid);
            if (!$stmt->execute()) return false;
        }
        return true;
    }
}
