<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') redirect('login.php');

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id === $_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot delete your own account.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "User deleted successfully.";
    }
    redirect('admin_users.php');
}

// Handle Create or Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

    try {
        if ($user_id > 0) {
            // UPDATE existing user
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password_hash=?, role=? WHERE user_id=?");
                $stmt->execute([$username, $email, $password, $role, $user_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, role=? WHERE user_id=?");
                $stmt->execute([$username, $email, $role, $user_id]);
            }
            $_SESSION['success'] = "User updated successfully.";
        } else {
            // CREATE new user
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $password, $role]);
            $_SESSION['success'] = "User added successfully.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Email already exists or database error.";
    }
    redirect('admin_users.php');
}

// Check if editing
$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editUser = $stmt->fetch();
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
require_once '../app/Views/layouts/admin_header.php';
?>

<a href="#" class="btn-add" onclick="document.getElementById('userForm').style.display='block'"><i class="fa-solid fa-plus"></i> Add New User</a>

<div id="userForm" class="form-box" style="display: <?php echo $editUser ? 'block' : 'none'; ?>; margin-bottom: 20px;">
    <h3><?php echo $editUser ? 'Edit User' : 'Create New User'; ?></h3>
    <form method="POST">
        <input type="hidden" name="user_id" value="<?php echo $editUser ? $editUser['user_id'] : ''; ?>">
        <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo $editUser ? escape($editUser['username']) : ''; ?>" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo $editUser ? escape($editUser['email']) : ''; ?>" required></div>
        <div class="form-group">
            <label>Password <?php echo $editUser ? '(Leave blank to keep current)' : ''; ?></label>
            <input type="password" name="password" <?php echo $editUser ? '' : 'required'; ?>>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="parent" <?php echo ($editUser && $editUser['role']=='parent') ? 'selected' : ''; ?>>Parent</option>
                <option value="driver" <?php echo ($editUser && $editUser['role']=='driver') ? 'selected' : ''; ?>>Driver</option>
                <option value="admin" <?php echo ($editUser && $editUser['role']=='admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn-submit">Save User</button>
    </form>
</div>

<table class="data-table">
    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach($users as $user): ?>
        <tr>
            <td><?php echo $user['user_id']; ?></td>
            <td><?php echo escape($user['username']); ?></td>
            <td><?php echo escape($user['email']); ?></td>
            <td><?php echo ucfirst($user['role']); ?></td>
            <td>
                <a href="?edit=<?php echo $user['user_id']; ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i> Edit</a>
                <a href="?delete=<?php echo $user['user_id']; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-trash"></i> Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>