<?php

require_once __DIR__ . '/Database.php';

class CommentModel {

    private $db;
    private $conn;

    public function __construct() {
        $this->db   = new Database();
        $this->conn = $this->db->connect();
    }

    private function clean($data) {
        return trim(strip_tags($data));
    }

    public function getByPost($postId) {
        $postId = (int)$postId;
        $stmt = $this->db->prepare(
            "SELECT c.*, u.username
             FROM comments c
             JOIN users u ON c.user_id = u.id
             WHERE c.post_id = ?
             ORDER BY c.created_at ASC"
        );
        $stmt->bind_param("i", $postId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function add($postId, $userId, $content) {
        $postId  = (int)$postId;
        $userId  = (int)$userId;
        $content = $this->clean($content);

        if ($content === '') {
            return array('success' => false, 'message' => 'Comment cannot be empty.');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iis", $postId, $userId, $content);

        if ($stmt->execute()) {
            $stmt->close();
            return array('success' => true, 'message' => 'Comment added!');
        }

        $stmt->close();
        return array('success' => false, 'message' => 'Failed to add comment.');
    }

    public function delete($id) {
        $id = (int)$id;
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getAll() {
        $result = $this->db->query(
            "SELECT c.*, u.username, p.title AS post_title
             FROM comments c
             JOIN users u ON c.user_id = u.id
             JOIN posts p ON c.post_id = p.id
             ORDER BY c.created_at DESC"
        );
        return $this->db->fetchAll($result);
    }

    public function countAll() {
        $result = $this->db->query("SELECT COUNT(*) as total FROM comments");
        $row = $this->db->fetch($result);
        return $row['total'];
    }
}
?>
