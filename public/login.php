<?php
require_once '../app/Helpers/security.php';
require_once '../config/database.php';
require_once '../app/Controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController($pdo);
    $auth->login(); 
}

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success_message'] ?? '';
$old = $_SESSION['old_input'] ?? []; // Capture old input

// Clear sessions so they don't show again on refresh
unset($_SESSION['errors'], $_SESSION['success_message'], $_SESSION['old_input']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - School Bus Attendance</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .auth-container { max-width: 400px; margin: 60px auto; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .auth-container h2 { color: #0b3d91; text-align: center; margin-bottom: 25px; font-weight: 700; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 14px; color: #333; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus { border-color: #0b3d91; outline: none; box-shadow: 0 0 0 3px rgba(11, 61, 145, 0.1); }
        .btn-submit { width: 100%; padding: 12px; background: #0b3d91; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; font-size: 16px; transition: 0.3s; }
        .btn-submit:hover { background: #1565c0; }
        .error-box { background: #ffebee; color: #c62828; padding: 12px; border-radius: 5px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #c62828; }
        .success-box { background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 5px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #2e7d32; }
        .register-link { text-align: center; margin-top: 20px; display: block; color: #1565c0; text-decoration: none; font-size: 14px; font-weight: 500; }
        .register-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="auth-container">
        <h2><i class="fa-solid fa-bus" style="color: #0b3d91; margin-right: 10px;"></i>Login</h2>
        
        <?php if (!empty($success)): ?>
            <div class="success-box">
                <i class="fa-solid fa-circle-check"></i> <?php echo escape($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p><i class="fa-solid fa-triangle-exclamation"></i> <?php echo escape($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label>Email Address</label>
                <!-- Value is preserved using $old if login fails -->
                <input type="email" name="email" value="<?php echo escape($old['email'] ?? ''); ?>" required placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit" class="btn-submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
            <a href="register.php" class="register-link">Don't have an account? Register here</a>
        </form>
    </div>
</body>
</html>