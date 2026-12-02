<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') redirect('login.php');

// Fetch Stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalBuses = $pdo->query("SELECT COUNT(*) FROM buses")->fetchColumn();
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalDrivers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='driver'")->fetchColumn();
$totalParents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='parent'")->fetchColumn();
$today = date('Y-m-d');
$todayAttendance = $pdo->query("SELECT COUNT(*) FROM attendance_logs WHERE date = '$today'")->fetchColumn();

require_once '../app/Views/layouts/admin_header.php';
?>

<div class="stats-grid">
    <div class="stat-card"><h3>Total Users</h3><p><?php echo $totalUsers; ?></p></div>
    <div class="stat-card"><h3>Total Buses</h3><p><?php echo $totalBuses; ?></p></div>
    <div class="stat-card"><h3>Total Students</h3><p><?php echo $totalStudents; ?></p></div>
    <div class="stat-card"><h3>Total Drivers</h3><p><?php echo $totalDrivers; ?></p></div>
    <div class="stat-card"><h3>Total Parents</h3><p><?php echo $totalParents; ?></p></div>
    <div class="stat-card"><h3>Today's Attendance</h3><p><?php echo $todayAttendance; ?></p></div>
</div>

<h2>Recent Activities (Sample)</h2>
<table class="data-table">
    <tr><th>Date</th><th>Activity</th><th>Status</th></tr>
    <tr><td><?php echo date('Y-m-d'); ?></td><td>System initialized successfully.</td><td>Completed</td></tr>
</table>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>