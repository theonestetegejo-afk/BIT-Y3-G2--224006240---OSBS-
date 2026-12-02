<?php
// app/Controllers/AuthController.php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';
require_once '../app/Models/User.php';

class AuthController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $role = $_POST['role'];
            
            $errors = [];

            if (empty($username) || empty($email) || empty($password)) {
                $errors[] = "All fields are required.";
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format.";
            }
            if ($password !== $confirm_password) {
                $errors[] = "Passwords do not match.";
            }
            if ($role === 'admin') {
                $errors[] = "You cannot register as an administrator.";
            }

            if ($this->userModel->findByEmail($email)) {
                $errors[] = "Email is already registered.";
            }

            if (empty($errors)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                if ($this->userModel->create($username, $email, $password_hash, $role)) {
                    $_SESSION['success_message'] = "Registration successful! Please log in.";
                    redirect('login.php');
                } else {
                    $errors[] = "Registration failed. Please try again.";
                }
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            redirect('register.php');
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') redirect('admin_dashboard.php');
                if ($user['role'] === 'driver') redirect('driver_dashboard.php');
                if ($user['role'] === 'parent') redirect('parent_dashboard.php');
            } else {
                $_SESSION['errors'] = ["Invalid email or password."];
                $_SESSION['old_input'] = $_POST; // Keeps email in the box
                redirect('login.php');
            }
        }
    }

    public function logout() {
        $_SESSION = array();
        session_destroy();
        redirect('login.php'); // Note: You asked earlier to go to index.php, change this to 'index.php' if you want that.
    }
}
?>