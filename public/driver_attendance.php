<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'driver') redirect('login.php');

$driver_id = $_SESSION['user_id'];

// Fetch driver's bus
$stmt = $pdo->prepare("SELECT * FROM buses WHERE driver_user_id = ?");
$stmt->execute([$driver_id]);
$bus = $stmt->fetch();

if (!$bus) {
    $_SESSION['error'] = "No bus assigned.";
    redirect('driver_dashboard.php');
}

$bus_id = $bus['bus_id'];
$today = date('Y-m-d');
$now = date('Y-m-d H:i:s');

// Handle Boarding (STAGE 12)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['board_student'])) {
    $student_id = (int)$_POST['student_id'];
    
    // Business Rule: Check if student already has an active boarding today
    $stmt = $pdo->prepare("SELECT log_id FROM attendance_logs WHERE student_id = ? AND date = ? AND alighted_at IS NULL");
    $stmt->execute([$student_id, $today]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Student is already onboard. They must alight first.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO attendance_logs (bus_id, student_id, boarded_at, date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$bus_id, $student_id, $now, $today]);
            $_SESSION['success'] = "Student boarded successfully at " . date('H:i:s');
        } catch (PDOException $e) {
            $_SESSION['error'] = "Failed to record boarding.";
        }
    }
    redirect('driver_attendance.php');
}

// Handle Alighting (STAGE 13)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alight_student'])) {
    $log_id = (int)$_POST['log_id'];
    
    // Verify ownership and that they haven't alighted yet
    $stmt = $pdo->prepare("SELECT * FROM attendance_logs WHERE log_id = ? AND bus_id = ? AND alighted_at IS NULL");
    $stmt->execute([$log_id, $bus_id]);
    $log = $stmt->fetch();
    
    if ($log) {
        try {
            $stmt = $pdo->prepare("UPDATE attendance_logs SET alighted_at = ? WHERE log_id = ?");
            $stmt->execute([$now, $log_id]);
            $_SESSION['success'] = "Student alighted successfully at " . date('H:i:s');
        } catch (PDOException $e) {
            $_SESSION['error'] = "Failed to record alighting.";
        }
    } else {
        $_SESSION['error'] = "Invalid alighting request.";
    }
    redirect('driver_attendance.php');
}

// Fetch all students in the system (Driver can board any student)
$students = $pdo->query("SELECT student_id, reg_number, full_name FROM students ORDER BY full_name ASC")->fetchAll();

// Fetch students currently onboard this bus
$stmt = $pdo->prepare("
    SELECT a.log_id, a.boarded_at, s.full_name, s.reg_number 
    FROM attendance_logs a 
    JOIN students s ON a.student_id = s.student_id 
    WHERE a.bus_id = ? AND a.date = ? AND a.alighted_at IS NULL
");
$stmt->execute([$bus_id, $today]);
$onboard_students = $stmt->fetchAll();

require_once '../app/Views/layouts/driver_header.php';
?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    
    <!-- LEFT: Boarding Section -->
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <h2 style="color: #1565c0; margin-bottom: 15px;"><i class="fa-solid fa-arrow-right-to-bracket"></i> Record Boarding</h2>
        <p style="margin-bottom: 15px; color: #666;">Select a student who is entering the bus.</p>
        
        <form method="POST">
            <div class="form-group">
                <label>Select Student</label>
                <select name="student_id" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    <option value="">-- Choose Student --</option>
                    <?php foreach($students as $student): ?>
                        <option value="<?php echo $student['student_id']; ?>">
                            <?php echo escape($student['full_name']) . " (" . escape($student['reg_number']) . ")"; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="board_student" class="btn-action btn-board" style="width: 100%; padding: 12px;">
                <i class="fa-solid fa-check"></i> Mark as Boarded
            </button>
        </form>
    </div>

    <!-- RIGHT: Alighting Section -->
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <h2 style="color: #f57c00; margin-bottom: 15px;"><i class="fa-solid fa-arrow-right-from-bracket"></i> Record Alighting</h2>
        <p style="margin-bottom: 15px; color: #666;">Students currently on the bus.</p>
        
        <?php if(empty($onboard_students)): ?>
            <div style="background: #f4f7f6; padding: 20px; text-align: center; border-radius: 5px;">
                <p>No students are currently onboard.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr><th>Student</th><th>Boarded At</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach($onboard_students as $os): ?>
                    <tr>
                        <td>
                            <strong><?php echo escape($os['full_name']); ?></strong><br>
                            <small><?php echo escape($os['reg_number']); ?></small>
                        </td>
                        <td><?php echo date('H:i:s', strtotime($os['boarded_at'])); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="log_id" value="<?php echo $os['log_id']; ?>">
                                <button type="submit" name="alight_student" class="btn-action btn-alight" onclick="return confirm('Confirm alighting for this student?');">
                                    Alight
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php require_once '../app/Views/layouts/driver_footer.php'; ?>