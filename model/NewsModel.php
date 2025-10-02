<?php
require_once __DIR__ . '/connection.php';

class NewsModel {
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function fetchAllPosts(): array
    {
        $sql = "SELECT id, tieu_de, noi_dung, hinh_anh, ngay_dang FROM tin_tuc ORDER BY ngay_dang DESC";
        $result = $this->connection->query($sql);
        if (!$result) {
            return [];
        }
        $posts = [];
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
        return $posts;
    }

    public function fetchPostById(int $id): ?array
    {
        $stmt = $this->connection->prepare("SELECT id, tieu_de, noi_dung, hinh_anh, ngay_dang FROM tin_tuc WHERE id = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $post = $result ? $result->fetch_assoc() : null;
        $stmt->close();
        return $post ?: null;
    }
}
?>


