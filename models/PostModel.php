<?php

require_once __DIR__ . '/Database.php';

class PostModel {

    private $db;
    private $conn;

    public function __construct() {
        $this->db   = new Database();
        $this->conn = $this->db->connect();
    }

    private function clean($data) {
        return trim(strip_tags($data));
    }

    public function getAllPublished() {
        $result = $this->db->query(
            "SELECT p.*, u.username, c.name AS category_name
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'published'
             ORDER BY p.created_at DESC"
        );
        return $this->db->fetchAll($result);
    }

    public function getAll() {
        $result = $this->db->query(
            "SELECT p.*, u.username, c.name AS category_name
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             ORDER BY p.created_at DESC"
        );
        return $this->db->fetchAll($result);
    }

    public function getById($id) {
        $id = (int)$id;
        $stmt = $this->db->prepare(
            "SELECT p.*, u.username, c.name AS category_name
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getByCategory($catId) {
        $catId = (int)$catId;
        $stmt = $this->db->prepare(
            "SELECT p.*, u.username, c.name AS category_name
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.category_id = ? AND p.status = 'published'
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("i", $catId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getByUser($userId) {
        $userId = (int)$userId;
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.user_id = ?
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function create($userId, $categoryId, $title, $content, $status = 'published') {
        $userId     = (int)$userId;
        $categoryId = $categoryId ? (int)$categoryId : null;
        $title      = $this->clean($title);
        $content    = trim($content);
        $status     = in_array($status, ['draft', 'published']) ? $status : 'published';

        if ($title === '' || $content === '') {
            return array('success' => false, 'message' => 'Title and content are required.');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO posts (user_id, category_id, title, content, status) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iisss", $userId, $categoryId, $title, $content, $status);

        if ($stmt->execute()) {
            $newId = $this->db->lastInsertId();
            $stmt->close();
            return array('success' => true, 'message' => 'Post created!', 'id' => $newId);
        }

        $stmt->close();
        return array('success' => false, 'message' => 'Failed to create post.');
    }

    public function update($id, $categoryId, $title, $content, $status) {
        $id         = (int)$id;
        $categoryId = $categoryId ? (int)$categoryId : null;
        $title      = $this->clean($title);
        $content    = trim($content);
        $status     = in_array($status, ['draft', 'published']) ? $status : 'published';

        $stmt = $this->db->prepare(
            "UPDATE posts SET category_id=?, title=?, content=?, status=? WHERE id=?"
        );
        $stmt->bind_param("isssi", $categoryId, $title, $content, $status, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function delete($id) {
        $id = (int)$id;
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function countAll() {
        $result = $this->db->query("SELECT COUNT(*) as total FROM posts");
        $row = $this->db->fetch($result);
        return $row['total'];
    }
}
?>
