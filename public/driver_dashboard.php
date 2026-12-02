<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'driver') redirect('login.php');

$driver_id = $_SESSION['user_id'];

// Fetch assigned bus
$stmt = $pdo->prepare("SELECT * FROM buses WHERE driver_user_id = ?");
$stmt->execute([$driver_id]);
$bus = $stmt->fetch();

$total_students = 0;
$onboard_count = 0;
$completed_today = 0;

if ($bus) {
    // Count all students in system (since any student can board this bus)
    $total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    
    // Count students currently onboard (boarded but not alighted today)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance_logs WHERE bus_id = ? AND date = ? AND alighted_at IS NULL");
    $stmt->execute([$bus['bus_id'], date('Y-m-d')]);
    $onboard_count = $stmt->fetchColumn();

    // Count completed journeys today
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance_logs WHERE bus_id = ? AND date = ? AND alighted_at IS NOT NULL");
    $stmt->execute([$bus['bus_id'], date('Y-m-d')]);
    $completed_today = $stmt->fetchColumn();
}

require_once '../app/Views/layouts/driver_header.php';
?>

<?php if(!$bus): ?>
    <div class="alert alert-error">
        <h3>No Bus Assigned</h3>
        <p>You have not been assigned to a bus yet. Please contact the administrator.</p>
    </div>
<?php else: ?>
    <div class="stats-grid">
        <div class="stat-card" style="border-left-color: #1565c0;">
            <h3>My Assigned Bus</h3>
            <p style="font-size: 20px;"><?php echo escape($bus['plate_no']); ?></p>
        </div>
        <div class="stat-card" style="border-left-color: #f57c00;">
            <h3>Bus Capacity</h3>
            <p><?php echo $bus['capacity']; ?> Students</p>
        </div>
        <div class="stat-card">
            <h3>Currently Onboard</h3>
            <p><?php echo $onboard_count; ?></p>
        </div>
        <div class="stat-card" style="border-left-color: #0b3d91;">
            <h3>Completed Journeys Today</h3>
            <p><?php echo $completed_today; ?></p>
        </div>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center;">
        <h3>Ready to record attendance?</h3>
        <p style="margin: 10px 0; color: #666;">Go to the attendance page to mark students boarding or alighting.</p>
        <a href="driver_attendance.php" class="btn-action btn-board" style="font-size: 16px; padding: 12px 25px; display: inline-block;">
            <i class="fa-solid fa-clipboard-list"></i> Go to Attendance Page
        </a>
    </div>
<?php endif; ?>

<?php require_once '../app/Views/layouts/driver_footer.php'; ?>