<?php
session_start();
include '../includes/db.php';

// Thêm danh mục mới
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = $conn->real_escape_string($_POST['category_name']);
    $conn->query("INSERT INTO categories (category_name) VALUES ('$name')");
}

// Xóa danh mục
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM categories WHERE category_id = $id");
    header("Location: admin_category.php");
    exit();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Danh mục</title>
    <link rel="stylesheet" href="/nhasachphp/css/style.css">
</head>
<body>
    <div class="admin-layout" style="display: flex;">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="admin-content" style="flex: 1; padding: 20px;">
            <h2>Quản lý Danh mục Sách</h2>
            <form action="admin_category.php" method="POST" style="margin-bottom: 20px;">
                <input type="text" name="category_name" placeholder="Tên danh mục mới" required style="padding: 8px;">
                <button type="submit" name="add_category" style="padding: 8px 15px; background: #28a745; color: #fff; border: none;">Thêm mới</button>
            </form>

            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên Danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($categories && $categories->num_rows > 0): ?>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $cat['category_id']; ?></td>
                                <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                                <td><a href="admin_category.php?delete=<?php echo $cat['category_id']; ?>" style="color: red;" onclick="return confirm('Xóa danh mục này?')">Xóa</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>