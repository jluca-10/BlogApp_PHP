<?php

require_once __DIR__ . '/../models/PostModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/CommentModel.php';

class PostController {

    private $postModel;
    private $catModel;
    private $commentModel;

    public function __construct() {
        $this->postModel    = new PostModel();
        $this->catModel     = new CategoryModel();
        $this->commentModel = new CommentModel();
    }

    private function requireLogin() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    private function requireAdmin() {
        $this->requireLogin();
        if ($_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
    }

    // Show home with recent posts
    public function home() {
        $posts      = $this->postModel->getAllPublished();
        $categories = $this->catModel->getAll();
        include __DIR__ . '/../views/user/home.php';
    }

    // Show blog listing (all or by category)
    public function blog() {
        $currentCat = '';
        if (!empty($_GET['cat'])) {
            $catId      = (int)$_GET['cat'];
            $posts      = $this->postModel->getByCategory($catId);
            $cats       = $this->catModel->getAll();
            foreach ($cats as $c) {
                if ($c['id'] == $catId) { $currentCat = $c['name']; break; }
            }
        } else {
            $posts = $this->postModel->getAllPublished();
        }
        $categories = $this->catModel->getAll();
        include __DIR__ . '/../views/user/blog.php';
    }

    // View single post + comments
    public function viewPost() {
        $id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $post = $this->postModel->getById($id);

        $commentError   = '';
        $commentSuccess = '';
        $categories     = $this->catModel->getAll();

        // Handle comment submission
        if (isset($_POST['add_comment'])) {
            $this->requireLogin();
            $result = $this->commentModel->add($id, $_SESSION['user_id'], $_POST['comment']);
            if ($result['success']) {
                $commentSuccess = $result['message'];
            } else {
                $commentError = $result['message'];
            }
        }

        $comments = $this->commentModel->getByPost($id);
        include __DIR__ . '/../views/user/post.php';
    }

    // Show new post form
    public function newPostForm() {
        $this->requireLogin();
        $categories  = $this->catModel->getAll();
        $postError   = '';
        $postSuccess = '';
        include __DIR__ . '/../views/user/post_form.php';
    }

    // Handle new post creation
    public function createPost() {
        $this->requireLogin();
        $categories  = $this->catModel->getAll();
        $postError   = '';
        $postSuccess = '';

        if (isset($_POST['do_create'])) {
            $title      = isset($_POST['title'])       ? $_POST['title']       : '';
            $content    = isset($_POST['content'])     ? $_POST['content']     : '';
            $catId      = isset($_POST['category_id']) ? $_POST['category_id'] : null;
            $status     = isset($_POST['status'])      ? $_POST['status']      : 'published';

            $result = $this->postModel->create($_SESSION['user_id'], $catId, $title, $content, $status);

            if ($result['success']) {
                header('Location: index.php?page=post&id=' . $result['id']);
                exit;
            } else {
                $postError = $result['message'];
            }
        }

        include __DIR__ . '/../views/user/post_form.php';
    }

    // Show edit form
    public function editPostForm() {
        $this->requireLogin();
        $id       = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $editPost = $this->postModel->getById($id);

        if (!$editPost || ($editPost['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin')) {
            header('Location: index.php?page=my_posts');
            exit;
        }

        $categories  = $this->catModel->getAll();
        $postError   = '';
        $postSuccess = '';

        if (isset($_POST['do_edit'])) {
            $title   = isset($_POST['title'])       ? $_POST['title']       : '';
            $content = isset($_POST['content'])     ? $_POST['content']     : '';
            $catId   = isset($_POST['category_id']) ? $_POST['category_id'] : null;
            $status  = isset($_POST['status'])      ? $_POST['status']      : 'published';

            $ok = $this->postModel->update($id, $catId, $title, $content, $status);
            if ($ok) {
                header('Location: index.php?page=post&id=' . $id);
                exit;
            } else {
                $postError = 'Failed to update post.';
            }
        }

        include __DIR__ . '/../views/user/post_form.php';
    }

    // Delete post (user's own)
    public function deletePost() {
        $this->requireLogin();
        $id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $post = $this->postModel->getById($id);

        if ($post && ($post['user_id'] == $_SESSION['user_id'] || $_SESSION['role'] === 'admin')) {
            $this->postModel->delete($id);
        }
        header('Location: index.php?page=my_posts');
        exit;
    }

    // My posts page
    public function myPosts() {
        $this->requireLogin();
        $myPosts   = $this->postModel->getByUser($_SESSION['user_id']);
        $deleteMsg = '';
        include __DIR__ . '/../views/user/my_posts.php';
    }

    // Delete a comment from post page
    public function deleteComment() {
        $this->requireLogin();
        $id     = isset($_GET['id'])   ? (int)$_GET['id']   : 0;
        $postId = isset($_GET['post']) ? (int)$_GET['post']  : 0;
        if ($_SESSION['role'] === 'admin') {
            $this->commentModel->delete($id);
        }
        header('Location: index.php?page=post&id=' . $postId);
        exit;
    }
}
?>
