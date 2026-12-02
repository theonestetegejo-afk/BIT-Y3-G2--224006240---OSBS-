<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') redirect('login.php');

// Overall Stats
$total_logs = $pdo->query("SELECT COUNT(*) FROM attendance_logs")->fetchColumn();
$completed_logs = $pdo->query("SELECT COUNT(*) FROM attendance_logs WHERE alighted_at IS NOT NULL")->fetchColumn();
$pending_logs = $total_logs - $completed_logs;

// Bus Performance
$bus_stats = $pdo->query("
    SELECT b.plate_no, COUNT(a.log_id) as total_rides 
    FROM buses b 
    LEFT JOIN attendance_logs a ON b.bus_id = a.bus_id 
    GROUP BY b.bus_id
")->fetchAll();

require_once '../app/Views/layouts/admin_header.php';
?>

<h2 style="margin-bottom: 20px; color: #0b3d91;">System Reports</h2>

<div class="stats-grid">
    <div class="stat-card"><h3>Total Rides Recorded</h3><p><?php echo $total_logs; ?></p></div>
    <div class="stat-card" style="border-left-color: #2e7d32;"><h3>Completed Journeys</h3><p><?php echo $completed_logs; ?></p></div>
    <div class="stat-card" style="border-left-color: #e65100;"><h3>Pending/Onboard</h3><p><?php echo $pending_logs; ?></p></div>
</div>

<div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-top: 20px;">
    <h3 style="margin-bottom: 15px;">Bus Usage Summary</h3>
    <table class="data-table">
        <thead>
            <tr><th>Bus Plate Number</th><th>Total Rides Recorded</th></tr>
        </thead>
        <tbody>
            <?php foreach($bus_stats as $stat): ?>
            <tr>
                <td><?php echo escape($stat['plate_no']); ?></td>
                <td><?php echo $stat['total_rides']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>