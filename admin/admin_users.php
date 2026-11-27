<?php
session_start();
include '../includes/db.php';

// Thay đổi vai trò (Role)
if (isset($_POST['change_role'])) {
    $u_id = (int)$_POST['user_id'];
    $role = $conn->real_escape_string($_POST['role']);
    $conn->query("UPDATE users SET role = '$role' WHERE user_id = $u_id");
}

// Xóa người dùng
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE user_id = $id");
    header("Location: admin_users.php");
    exit();
}

$users = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Người dùng</title>
    <link rel="stylesheet" href="/nhasachphp/css/style.css">
</head>
<body>
    <div class="admin-layout" style="display: flex;">
        <?php include '../includes/admin_sidebar.php'; ?>
        <main class="admin-content" style="flex: 1; padding: 20px;">
            <h2>Quản lý Người dùng</h2>
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên tài khoản</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users && $users->num_rows > 0): ?>
                        <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <form action="admin_users.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                        <select name="role" onchange="this.form.submit()">
                                            <option value="customer" <?php if($user['role'] == 'customer') echo 'selected'; ?>>Khách hàng</option>
                                            <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                                        </select>
                                        <input type="hidden" name="change_role" value="1">
                                    </form>
                                </td>
                                <td>
                                    <a href="admin_users.php?delete=<?php echo $user['user_id']; ?>" style="color: red;" onclick="return confirm('Xóa tài khoản này?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>