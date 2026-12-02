<?php
// 1. Load the security helper first
require_once __DIR__ . '/../../Helpers/security.php';

// 2. Load and use the Middleware for protection
require_once __DIR__ . '/../../Middleware/AuthMiddleware.php';
AuthMiddleware::role('parent');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parent Portal - School Bus System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #1565c0; color: white; padding: 20px 0; } /* Blue for Parent */
        .sidebar h2 { text-align: center; font-size: 18px; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
        .sidebar a { display: block; color: #e3f2fd; text-decoration: none; padding: 12px 20px; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #0b3d91; border-left: 4px solid #ffd700; }
        .main-content { flex: 1; padding: 20px; background: #f4f7f6; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .top-bar h1 { font-size: 20px; color: #1565c0; }
        .btn-logout { background: #c62828; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px;}
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        .data-table th { background: #1565c0; color: white; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card h3 { color: #0b3d91; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;}
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .status-onboard { background: #fff3e0; color: #e65100; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <h2><i class="fa-solid fa-users"></i> Parent Portal</h2>
            <a href="parent_dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'parent_dashboard.php' ? 'active' : ''; ?>"><i class="fa-solid fa-gauge"></i> My Dashboard</a>
            <a href="logout.php" style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1);"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
        <div class="main-content">
            <div class="top-bar">
                <h1>Welcome, <?php echo escape($_SESSION['username']); ?></h1>
                <a href="logout.php" class="btn-logout"><i class="fa-solid fa-power-off"></i> Logout</a>
            </div>
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="background:#e8f5e9; color:#2e7d32; padding:10px; border-radius:5px; margin-bottom:15px;"><?php echo escape($_SESSION['success']); unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error" style="background:#ffebee; color:#c62828; padding:10px; border-radius:5px; margin-bottom:15px;"><?php echo escape($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>