<?php

require_once __DIR__ . '/Database.php';

class UserModel {

    private $db;
    private $conn;
    private $salt = "blog_salt_2024";

    public function __construct() {
        $this->db   = new Database();
        $this->conn = $this->db->connect();
    }

    private function clean($data) {
        return trim(strip_tags($data));
    }

    private function hashPassword($password) {
        return sha1($this->salt . $password);
    }

    public function checkUsername($username) {
        $username = $this->clean($username);
        if ($username === '') return false;

        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exists = ($stmt->num_rows > 0);
        $stmt->close();
        return $exists;
    }

    public function checkEmail($email) {
        $email = $this->clean($email);
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = ($stmt->num_rows > 0);
        $stmt->close();
        return $exists;
    }

    public function register($username, $email, $password, $role = 'user') {
        $username = $this->clean($username);
        $email    = $this->clean($email);
        $password = trim($password);

        if ($username === '' || $email === '' || $password === '') {
            return array('success' => false, 'message' => 'All fields are required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return array('success' => false, 'message' => 'Invalid email address.');
        }

        if ($this->checkUsername($username)) {
            return array('success' => false, 'message' => 'Username already taken.');
        }

        if ($this->checkEmail($email)) {
            return array('success' => false, 'message' => 'Email already registered.');
        }

        $role = in_array($role, ['user', 'admin']) ? $role : 'user';
        $hashed = $this->hashPassword($password);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $hashed, $role);

        if ($stmt->execute()) {
            $stmt->close();
            return array('success' => true, 'message' => 'Registration successful! You can now log in.');
        }

        $stmt->close();
        return array('success' => false, 'message' => 'Registration failed. Please try again.');
    }

    public function login($username, $password) {
        $username = $this->clean($username);
        $password = trim($password);

        if ($username === '' || $password === '') {
            return array('success' => false, 'message' => 'Username and password are required.');
        }

        $stmt = $this->db->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 0) {
            $stmt->close();
            return array('success' => false, 'message' => 'Invalid username or password.');
        }

        $stmt->bind_result($userId, $uname, $storedPassword, $role);
        $stmt->fetch();
        $stmt->close();

        if ($storedPassword !== $this->hashPassword($password)) {
            return array('success' => false, 'message' => 'Invalid username or password.');
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['user_id']  = $userId;
        $_SESSION['username'] = $uname;
        $_SESSION['role']     = $role;

        return array('success' => true, 'message' => 'Login successful!', 'role' => $role);
    }

    public function getAllUsers() {
        $result = $this->db->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
        return $this->db->fetchAll($result);
    }

    public function deleteUser($id) {
        $id = (int)$id;
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
