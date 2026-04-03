<?php

require_once __DIR__ . '/Database.php';

class CategoryModel {

    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->db->connect();
    }

    public function getAll() {
        $result = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $this->db->fetchAll($result);
    }

    public function create($name) {
        $name = trim(strip_tags($name));
        if ($name === '') return array('success' => false, 'message' => 'Category name required.');

        $stmt = $this->db->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) {
            $stmt->close();
            return array('success' => true, 'message' => 'Category created.');
        }
        $stmt->close();
        return array('success' => false, 'message' => 'Category already exists or failed.');
    }

    public function delete($id) {
        $id = (int)$id;
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
