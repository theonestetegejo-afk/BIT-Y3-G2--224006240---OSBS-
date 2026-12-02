<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') redirect('login.php');

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM buses WHERE bus_id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    $_SESSION['success'] = "Bus deleted successfully.";
    redirect('admin_buses.php');
}

// Handle Create or Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plate_no = trim($_POST['plate_no']);
    $capacity = (int)$_POST['capacity'];
    $driver_id = !empty($_POST['driver_user_id']) ? (int)$_POST['driver_user_id'] : null;
    $bus_id = isset($_POST['bus_id']) ? (int)$_POST['bus_id'] : 0;
    
    try {
        if ($bus_id > 0) {
            $stmt = $pdo->prepare("UPDATE buses SET plate_no=?, capacity=?, driver_user_id=? WHERE bus_id=?");
            $stmt->execute([$plate_no, $capacity, $driver_id, $bus_id]);
            $_SESSION['success'] = "Bus updated successfully.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO buses (plate_no, capacity, driver_user_id) VALUES (?, ?, ?)");
            $stmt->execute([$plate_no, $capacity, $driver_id]);
            $_SESSION['success'] = "Bus added successfully.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Plate number already exists or driver is already assigned.";
    }
    redirect('admin_buses.php');
}

// Check if editing
$editBus = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM buses WHERE bus_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editBus = $stmt->fetch();
}

$buses = $pdo->query("SELECT b.*, u.username as driver_name FROM buses b LEFT JOIN users u ON b.driver_user_id = u.user_id ORDER BY b.bus_id DESC")->fetchAll();
$drivers = $pdo->query("SELECT user_id, username FROM users WHERE role = 'driver'")->fetchAll();
require_once '../app/Views/layouts/admin_header.php';
?>

<a href="#" class="btn-add" onclick="document.getElementById('busForm').style.display='block'"><i class="fa-solid fa-plus"></i> Add New Bus</a>

<div id="busForm" class="form-box" style="display: <?php echo $editBus ? 'block' : 'none'; ?>; margin-bottom: 20px;">
    <h3><?php echo $editBus ? 'Edit Bus' : 'Register New Bus'; ?></h3>
    <form method="POST">
        <input type="hidden" name="bus_id" value="<?php echo $editBus ? $editBus['bus_id'] : ''; ?>">
        <div class="form-group"><label>Plate Number</label><input type="text" name="plate_no" value="<?php echo $editBus ? escape($editBus['plate_no']) : ''; ?>" required></div>
        <div class="form-group"><label>Capacity</label><input type="number" name="capacity" value="<?php echo $editBus ? $editBus['capacity'] : ''; ?>" required min="1"></div>
        <div class="form-group">
            <label>Assign Driver</label>
            <select name="driver_user_id">
                <option value="">-- Unassigned --</option>
                <?php foreach($drivers as $driver): ?>
                    <option value="<?php echo $driver['user_id']; ?>" <?php echo ($editBus && $editBus['driver_user_id'] == $driver['user_id']) ? 'selected' : ''; ?>>
                        <?php echo escape($driver['username']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn-submit">Save Bus</button>
    </form>
</div>

<table class="data-table">
    <thead><tr><th>Bus ID</th><th>Plate Number</th><th>Capacity</th><th>Assigned Driver</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach($buses as $bus): ?>
        <tr>
            <td><?php echo $bus['bus_id']; ?></td>
            <td><?php echo escape($bus['plate_no']); ?></td>
            <td><?php echo $bus['capacity']; ?></td>
            <td><?php echo $bus['driver_name'] ? escape($bus['driver_name']) : '<i>Unassigned</i>'; ?></td>
            <td>
                <a href="?edit=<?php echo $bus['bus_id']; ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i> Edit</a>
                <a href="?delete=<?php echo $bus['bus_id']; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-trash"></i> Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>