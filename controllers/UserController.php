<?php

require_once __DIR__ . '/../models/UserModel.php';

class UserController {

    private $model;

    // Secret key required for admin self-registration - change in production!
    private $adminSecretKey = 'ADMIN@2024';

    public function __construct() {
        $this->model = new UserModel();
    }

    // AJAX: check username availability
    public function checkUsername() {
        if (isset($_GET['username'])) {
            $username = trim($_GET['username']);
            if ($username === '') { echo 'ok'; exit; }
            echo $this->model->checkUsername($username) ? 'taken' : 'ok';
            exit;
        }
    }

    // Handle login form POST
    public function login() {
        $loginError    = '';
        $loginSuccess  = '';
        $signupError   = '';
        $signupSuccess = '';

        if (isset($_POST['do_login'])) {
            $username     = isset($_POST['login_username']) ? $_POST['login_username'] : '';
            $password     = isset($_POST['login_password']) ? $_POST['login_password'] : '';
            $selectedRole = isset($_POST['login_role'])     ? $_POST['login_role']     : 'user';
            $result       = $this->model->login($username, $password);

            if ($result['success']) {
                // Validate chosen role matches actual DB role
                if ($result['role'] !== $selectedRole) {
                    if (session_status() === PHP_SESSION_NONE) session_start();
                    session_destroy();
                    $loginError = ($selectedRole === 'admin')
                        ? 'This account does not have admin privileges. Please log in as Author.'
                        : 'This is an admin account. Please select the Admin login option.';
                } else {
                    header($result['role'] === 'admin'
                        ? 'Location: index.php?page=admin'
                        : 'Location: index.php');
                    exit;
                }
            } else {
                $loginError = $result['message'];
            }
        }

        if (isset($_POST['do_signup'])) {
            $username   = isset($_POST['signup_username'])  ? $_POST['signup_username']  : '';
            $email      = isset($_POST['signup_email'])     ? $_POST['signup_email']     : '';
            $password   = isset($_POST['signup_password'])  ? $_POST['signup_password']  : '';
            $signupRole = isset($_POST['signup_role'])      ? $_POST['signup_role']      : 'user';
            $adminKey   = isset($_POST['signup_admin_key']) ? trim($_POST['signup_admin_key']) : '';

            // Validate admin secret key
            if ($signupRole === 'admin' && $adminKey !== $this->adminSecretKey) {
                $signupError = 'Invalid admin secret key. Contact your system administrator.';
                include __DIR__ . '/../views/user/login.php';
                return;
            }

            $result = $this->model->register($username, $email, $password, $signupRole);

            if ($result['success']) {
                $signupSuccess = $result['message'];
            } else {
                $signupError = $result['message'];
            }
        }

        include __DIR__ . '/../views/user/login.php';
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
?>
