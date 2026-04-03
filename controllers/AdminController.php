<?php

require_once __DIR__ . '/../models/PostModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/CommentModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class AdminController {

    private $postModel;
    private $userModel;
    private $commentModel;
    private $catModel;

    public function __construct() {
        $this->postModel    = new PostModel();
        $this->userModel    = new UserModel();
        $this->commentModel = new CommentModel();
        $this->catModel     = new CategoryModel();
    }

    private function requireAdmin() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
    }

    public function dashboard() {
        $this->requireAdmin();

        $deleteMsg     = '';
        $userMsg       = '';
        $catMsg        = '';

        // Handle add category
        if (isset($_POST['add_category'])) {
            $result = $this->catModel->create($_POST['cat_name']);
            $catMsg = $result['message'];
        }

        $totalPosts    = $this->postModel->countAll();
        $allUsers      = $this->userModel->getAllUsers();
        $totalUsers    = count($allUsers);
        $totalComments = $this->commentModel->countAll();
        $allPosts      = $this->postModel->getAll();
        $allComments   = $this->commentModel->getAll();
        $allCategories = $this->catModel->getAll();

        include __DIR__ . '/../views/admin/dashboard.php';
    }

    public function deletePost() {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $this->postModel->delete($id);
        header('Location: index.php?page=admin&tab=posts');
        exit;
    }

    public function deleteUser() {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $this->userModel->deleteUser($id);
        header('Location: index.php?page=admin&tab=users');
        exit;
    }

    public function deleteComment() {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $this->commentModel->delete($id);
        header('Location: index.php?page=admin&tab=comments');
        exit;
    }

    public function deleteCategory() {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $this->catModel->delete($id);
        header('Location: index.php?page=admin&tab=categories');
        exit;
    }
}
?>
