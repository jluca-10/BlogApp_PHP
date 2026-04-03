<?php
// =============================================
//  BlueBlog — Front Controller (index.php)
// =============================================

if (session_status() === PHP_SESSION_NONE) session_start();

// Load controllers
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/PostController.php';
require_once __DIR__ . '/controllers/AdminController.php';

// Determine requested page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// ── AJAX endpoint: username availability check ──
if ($page === 'check_username') {
    $ctrl = new UserController();
    $ctrl->checkUsername();
    exit;
}

// ── Include header for all normal pages ──
include __DIR__ . '/views/layout/header.php';

// ── Route switch ──
switch ($page) {

    // ---- PUBLIC ----
    case 'home':
        $ctrl = new PostController();
        $ctrl->home();
        break;

    case 'blog':
        $ctrl = new PostController();
        $ctrl->blog();
        break;

    case 'post':
        $ctrl = new PostController();
        $ctrl->viewPost();
        break;

    // ---- AUTH ----
    case 'login':
        $ctrl = new UserController();
        $ctrl->login();
        break;

    case 'logout':
        $ctrl = new UserController();
        $ctrl->logout();
        break;

    // ---- USER MODULE ----
    case 'new_post':
        $ctrl = new PostController();
        if (isset($_POST['do_create'])) {
            $ctrl->createPost();
        } else {
            $ctrl->newPostForm();
        }
        break;

    case 'edit_post':
        $ctrl = new PostController();
        $ctrl->editPostForm();
        break;

    case 'delete_post':
        $ctrl = new PostController();
        $ctrl->deletePost();
        break;

    case 'my_posts':
        $ctrl = new PostController();
        $ctrl->myPosts();
        break;

    case 'delete_comment':
        $ctrl = new PostController();
        $ctrl->deleteComment();
        break;

    // ---- ADMIN MODULE ----
    case 'admin':
        $ctrl = new AdminController();
        $ctrl->dashboard();
        break;

    case 'admin_delete_post':
        $ctrl = new AdminController();
        $ctrl->deletePost();
        break;

    case 'admin_delete_user':
        $ctrl = new AdminController();
        $ctrl->deleteUser();
        break;

    case 'admin_delete_comment':
        $ctrl = new AdminController();
        $ctrl->deleteComment();
        break;

    case 'admin_delete_cat':
        $ctrl = new AdminController();
        $ctrl->deleteCategory();
        break;

    // ---- FALLBACK ----
    default:
        echo '<div class="page-wrap"><div class="alert alert-error">Page not found. <a href="index.php">Go Home</a></div></div>';
        break;
}

// ── Always include footer ──
include __DIR__ . '/views/layout/footer.php';
?>
