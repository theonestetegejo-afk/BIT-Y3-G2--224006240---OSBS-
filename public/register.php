<?php
require_once '../app/Helpers/security.php';
require_once '../config/database.php';
require_once '../app/Controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController($pdo);
    $auth->register(); // This handles redirecting to login.php
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
?>
<!-- HTML form below... -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - School Bus Attendance</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* ... Keep your existing CSS here ... */
        .auth-container { max-width: 400px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .auth-container h2 { color: #0b3d91; text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-submit { width: 100%; padding: 12px; background: #0b3d91; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .error-box { background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .login-link { text-align: center; margin-top: 15px; display: block; color: #0b3d91; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-container">
        <h2>Create an Account</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo escape($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="username" value="<?php echo escape($old['username'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo escape($old['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <div class="form-group">
                <label>I am a:</label>
                <select name="role" required>
                    <option value="parent">Parent</option>
                    <option value="driver">Driver</option>
                </select>
            </div>
            <button type="submit" class="btn-submit">Register</button>
            <a href="login.php" class="login-link">Already have an account? Login here</a>
        </form>
    </div>

</body>
<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const pass = document.querySelector('input[name="password"]').value;
    const confirmPass = document.querySelector('input[name="confirm_password"]').value;
    
    if (pass !== confirmPass) {
        e.preventDefault(); // Stop form submission
        alert('Client-Side Validation Error: Passwords do not match!');
    }
    if (pass.length < 6) {
        e.preventDefault();
        alert('Client-Side Validation Error: Password must be at least 6 characters.');
    }
});
</script>
</html>