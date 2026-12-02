<?php
// 1. Load the security helper first
require_once __DIR__ . '/../../Helpers/security.php';

// 2. Load and use the Middleware for protection
require_once __DIR__ . '/../../Middleware/AuthMiddleware.php';
AuthMiddleware::role('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - School Bus System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0b3d91; color: white; padding: 20px 0; }
        .sidebar h2 { text-align: center; font-size: 18px; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
        .sidebar a { display: block; color: #e3f2fd; text-decoration: none; padding: 12px 20px; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #1565c0; border-left: 4px solid #ffd700; }
        .main-content { flex: 1; padding: 20px; background: #f4f7f6; }
        
        /* Updated Top Bar Styles */
        .top-bar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .profile-section { display: flex; align-items: center; gap: 15px; }
        .profile-pic { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #0b3d91; }
        .profile-text h1 { font-size: 20px; color: #0b3d91; margin: 0; line-height: 1.2; }
        .profile-text p { font-size: 13px; color: #666; margin: 0; }
        
        .btn-logout { background: #c62828; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 5px solid #1565c0; }
        .stat-card h3 { font-size: 14px; color: #666; margin-bottom: 10px; }
        .stat-card p { font-size: 24px; font-weight: bold; color: #0b3d91; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        .data-table th { background: #0b3d91; color: white; }
        .btn-action { padding: 5px 10px; border-radius: 3px; text-decoration: none; color: white; font-size: 12px; margin-right: 5px; }
        .btn-edit { background: #f57c00; }
        .btn-delete { background: #c62828; }
        .btn-add { background: #2e7d32; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 15px; }
        .form-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 600px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-submit { background: #0b3d91; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .alert { padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-error { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <h2><i class="fa-solid fa-bus"></i> Admin Panel</h2>
            <a href="admin_dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : ''; ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="admin_users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_users.php' ? 'active' : ''; ?>"><i class="fa-solid fa-users"></i> Manage Users</a>
            <a href="admin_buses.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_buses.php' ? 'active' : ''; ?>"><i class="fa-solid fa-bus"></i> Manage Buses</a>
            <a href="admin_students.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_students.php' ? 'active' : ''; ?>"><i class="fa-solid fa-user-graduate"></i> Manage Students</a>
            <a href="admin_attendance.php"><i class="fa-solid fa-clipboard-list"></i> Attendance Logs</a>
            <a href="admin_reports.php"><i class="fa-solid fa-chart-pie"></i> Reports</a>
            <a href="logout.php" style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1);"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
        <div class="main-content">
            
            <!-- Top Bar with Profile Picture -->
            <div class="top-bar">
                <div class="profile-section">
                    <img src="assets/images/admin-profile.png" alt="Admin Profile" class="profile-pic">
                    <div class="profile-text">
                        <h1>Welcome, Theoneste</h1>
                        <p>System Administrator</p>
                    </div>
                </div>
                <a href="logout.php" class="btn-logout"><i class="fa-solid fa-power-off"></i> Logout</a>
            </div>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo escape($_SESSION['success']); unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error"><?php echo escape($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>