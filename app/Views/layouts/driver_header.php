<?php
// 1. Load the security helper first (for escape function)
require_once __DIR__ . '/../../Helpers/security.php';

// 2. Load and use the Middleware for protection
require_once __DIR__ . '/../../Middleware/AuthMiddleware.php';
AuthMiddleware::role('driver'); // Correct role is 'driver'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Driver Panel - School Bus System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #2e7d32; color: white; padding: 20px 0; } /* Green for Driver */
        .sidebar h2 { text-align: center; font-size: 18px; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
        .sidebar a { display: block; color: #e8f5e9; text-decoration: none; padding: 12px 20px; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #1b5e20; border-left: 4px solid #ffd700; }
        .main-content { flex: 1; padding: 20px; background: #f4f7f6; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .top-bar h1 { font-size: 20px; color: #2e7d32; }
        .btn-logout { background: #c62828; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 5px solid #2e7d32; }
        .stat-card h3 { font-size: 14px; color: #666; margin-bottom: 10px; }
        .stat-card p { font-size: 24px; font-weight: bold; color: #2e7d32; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        .data-table th { background: #2e7d32; color: white; }
        .btn-action { padding: 8px 12px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; }
        .btn-board { background: #1565c0; }
        .btn-alight { background: #f57c00; }
        .alert { padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-error { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <h2><i class="fa-solid fa-id-card"></i> Driver Panel</h2>
            <a href="driver_dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'driver_dashboard.php' ? 'active' : ''; ?>"><i class="fa-solid fa-gauge"></i> My Dashboard</a>
            <a href="driver_attendance.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'driver_attendance.php' ? 'active' : ''; ?>"><i class="fa-solid fa-clipboard-list"></i> Record Attendance</a>
            <a href="logout.php" style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1);"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
        <div class="main-content">
            <div class="top-bar">
                <h1>Welcome Driver, <?php echo escape($_SESSION['username']); ?></h1>
                <a href="logout.php" class="btn-logout"><i class="fa-solid fa-power-off"></i> Logout</a>
            </div>
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo escape($_SESSION['success']); unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error"><?php echo escape($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>