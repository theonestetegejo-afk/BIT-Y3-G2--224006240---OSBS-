<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') redirect('login.php');

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    $_SESSION['success'] = "Student deleted successfully.";
    redirect('admin_students.php');
}

// Handle Create or Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_number = trim($_POST['reg_number']);
    $full_name = trim($_POST['full_name']);
    $parent_phone = trim($_POST['parent_phone']);
    $parent_user_id = (int)$_POST['parent_user_id'];
    $student_id = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 0;
    
    try {
        if ($student_id > 0) {
            $stmt = $pdo->prepare("UPDATE students SET reg_number=?, full_name=?, parent_phone=?, parent_user_id=? WHERE student_id=?");
            $stmt->execute([$reg_number, $full_name, $parent_phone, $parent_user_id, $student_id]);
            $_SESSION['success'] = "Student updated successfully.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO students (reg_number, full_name, parent_phone, parent_user_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$reg_number, $full_name, $parent_phone, $parent_user_id]);
            $_SESSION['success'] = "Student registered successfully.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Registration number already exists or invalid parent.";
    }
    redirect('admin_students.php');
}

// Check if editing
$editStudent = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editStudent = $stmt->fetch();
}

$students = $pdo->query("SELECT s.*, u.username as parent_name FROM students s JOIN users u ON s.parent_user_id = u.user_id ORDER BY s.student_id DESC")->fetchAll();
$parents = $pdo->query("SELECT user_id, username FROM users WHERE role = 'parent'")->fetchAll();
require_once '../app/Views/layouts/admin_header.php';
?>

<a href="#" class="btn-add" onclick="document.getElementById('studentForm').style.display='block'"><i class="fa-solid fa-plus"></i> Register New Student</a>

<div id="studentForm" class="form-box" style="display: <?php echo $editStudent ? 'block' : 'none'; ?>; margin-bottom: 20px;">
    <h3><?php echo $editStudent ? 'Edit Student' : 'Register New Student'; ?></h3>
    <form method="POST">
        <input type="hidden" name="student_id" value="<?php echo $editStudent ? $editStudent['student_id'] : ''; ?>">
        <div class="form-group"><label>Registration Number</label><input type="text" name="reg_number" value="<?php echo $editStudent ? escape($editStudent['reg_number']) : ''; ?>" required></div>
        <div class="form-group"><label>Full Name</label><input type="text" name="full_name" value="<?php echo $editStudent ? escape($editStudent['full_name']) : ''; ?>" required></div>
        <div class="form-group"><label>Parent Phone</label><input type="text" name="parent_phone" value="<?php echo $editStudent ? escape($editStudent['parent_phone']) : ''; ?>" required></div>
        <div class="form-group">
            <label>Link to Parent Account</label>
            <select name="parent_user_id" required>
                <option value="">-- Select Parent --</option>
                <?php foreach($parents as $parent): ?>
                    <option value="<?php echo $parent['user_id']; ?>" <?php echo ($editStudent && $editStudent['parent_user_id'] == $parent['user_id']) ? 'selected' : ''; ?>>
                        <?php echo escape($parent['username']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn-submit">Save Student</button>
    </form>
</div>

<table class="data-table">
    <thead><tr><th>Reg No</th><th>Full Name</th><th>Parent Phone</th><th>Parent Account</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach($students as $student): ?>
        <tr>
            <td><?php echo escape($student['reg_number']); ?></td>
            <td><?php echo escape($student['full_name']); ?></td>
            <td><?php echo escape($student['parent_phone']); ?></td>
            <td><?php echo escape($student['parent_name']); ?></td>
            <td>
                <a href="?edit=<?php echo $student['student_id']; ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i> Edit</a>
                <a href="?delete=<?php echo $student['student_id']; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-trash"></i> Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>