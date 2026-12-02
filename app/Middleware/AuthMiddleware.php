<?php
// app/Middleware/AuthMiddleware.php
require_once __DIR__ . '/../Helpers/security.php';

class AuthMiddleware {
    
    // Check if user is logged in at all
    public static function check() {
        if (!isLoggedIn()) {
            $_SESSION['error'] = "Please log in to access this page.";
            redirect('login.php');
        }
    }

    // Check if user has a specific role
    public static function role($requiredRole) {
        self::check();
        if ($_SESSION['role'] !== $requiredRole) {
            $_SESSION['error'] = "Unauthorized access. You do not have permission to view that page.";
            // Redirect to their respective dashboard
            if ($_SESSION['role'] === 'admin') redirect('admin_dashboard.php');
            if ($_SESSION['role'] === 'driver') redirect('driver_dashboard.php');
            if ($_SESSION['role'] === 'parent') redirect('parent_dashboard.php');
        }
    }
}
?>