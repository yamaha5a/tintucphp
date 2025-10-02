<?php
require_once __DIR__ . '/../../model/connection.php';

class AdminNewsModel {
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function createPost(string $title, string $content, ?string $imageFileName): bool
    {
        $stmt = $this->connection->prepare("INSERT INTO tin_tuc (tieu_de, noi_dung, hinh_anh) VALUES (?, ?, ?)");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sss', $title, $content, $imageFileName);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>


