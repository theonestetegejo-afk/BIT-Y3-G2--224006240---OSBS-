<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'parent') redirect('login.php');

$parent_id = $_SESSION['user_id'];

// 1. Get Filter parameters
$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); // Default to today
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// 2. Fetch children linked to this parent (with search filter applied)
$sql_children = "SELECT * FROM students WHERE parent_user_id = ?";
$params_children = [$parent_id];

if (!empty($search_query)) {
    $sql_children .= " AND full_name LIKE ?";
    $params_children[] = "%$search_query%";
}

$stmt = $pdo->prepare($sql_children);
$stmt->execute($params_children);
$children = $stmt->fetchAll();

require_once '../app/Views/layouts/parent_header.php';
?>

<h2 style="margin-bottom: 20px; color: #0b3d91;">My Children</h2>

<?php if(empty($children)): ?>
    <div class="card" style="text-align: center; padding: 40px;">
        <i class="fa-solid fa-user-slash" style="font-size: 40px; color: #ccc; margin-bottom: 15px;"></i>
        <h3>No children found</h3>
        <p style="color: #666;">No children match your search, or none are registered to your account yet.</p>
        <a href="parent_dashboard.php" style="display:inline-block; margin-top:15px; padding: 8px 15px; background: #1565c0; color: white; border-radius: 5px; text-decoration: none;">Clear Search</a>
    </div>
<?php else: ?>
    
    <!-- Search & Filter Bar -->
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px;">
        <form method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
            <div>
                <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px;">Search Child Name</label>
                <input type="text" name="search" value="<?php echo escape($search_query); ?>" placeholder="e.g., Alice" style="padding: 8px; border: 1px solid #ccc; border-radius: 5px; width: 200px;">
            </div>
            <div>
                <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px;">Filter by Date</label>
                <input type="date" name="date" value="<?php echo escape($filter_date); ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
            </div>
            <button type="submit" class="btn-submit" style="padding: 9px 15px; background: #1565c0; color: white; border: none; border-radius: 5px; cursor: pointer;">Apply Filter</button>
            <a href="parent_dashboard.php" style="padding: 9px 15px; text-decoration:none; color:#666; background: #eee; border-radius: 5px;">Clear</a>
        </form>
    </div>

    <?php foreach($children as $child): ?>
        <div class="card">
            <h3 style="border-bottom: 2px solid #1565c0; padding-bottom: 10px;">
                <i class="fa-solid fa-user-graduate" style="color: #1565c0;"></i> 
                <?php echo escape($child['full_name']); ?> 
                <span style="font-size: 14px; color: #666; font-weight: normal;">(<?php echo escape($child['reg_number']); ?>)</span>
            </h3>
            
            <?php
            // Fetch attendance history for this child based on Date filter
            $sql = "
                SELECT a.*, b.plate_no 
                FROM attendance_logs a 
                JOIN buses b ON a.bus_id = b.bus_id 
                WHERE a.student_id = ?
            ";
            $params = [$child['student_id']];

            // Add Date Filter
            if (!empty($filter_date)) {
                $sql .= " AND a.date = ?";
                $params[] = $filter_date;
            }

            $sql .= " ORDER BY a.boarded_at DESC";
            
            $stmt2 = $pdo->prepare($sql);
            $stmt2->execute($params);
            $logs = $stmt2->fetchAll();
            ?>

            <?php if(empty($logs)): ?>
                <p style="color: #666; margin-top: 15px;"><i class="fa-solid fa-info-circle"></i> No travel records found for this date.</p>
            <?php else: ?>
                <div class="table-container" style="margin-top: 15px; padding: 0; overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Bus Plate</th>
                                <th>Boarding Time</th>
                                <th>Alighting Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($logs as $log): ?>
                            <tr>
                                <td><?php echo escape($log['date']); ?></td>
                                <td><?php echo escape($log['plate_no']); ?></td>
                                <td>
                                    <span style="color: #2e7d32; font-weight: bold;">
                                        <i class="fa-solid fa-arrow-right-to-bracket"></i> 
                                        <?php echo date('H:i:s', strtotime($log['boarded_at'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($log['alighted_at']): ?>
                                        <span style="color: #e65100; font-weight: bold;">
                                            <i class="fa-solid fa-arrow-right-from-bracket"></i> 
                                            <?php echo date('H:i:s', strtotime($log['alighted_at'])); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #999;">--:--</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($log['alighted_at']): ?>
                                        <span class="status-badge status-completed">Completed</span>
                                    <?php else: ?>
                                        <span class="status-badge status-onboard">On Bus</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once '../app/Views/layouts/parent_footer.php'; ?>