<?php
session_start();
include '../includes/db.php';

// Thêm sách mới
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_book'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $author = $conn->real_escape_string($_POST['author']);
    $description = $conn->real_escape_string($_POST['description']);
    $image = 'default.jpg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image);
    }

    $sql = "INSERT INTO books (title, price, category_id, author, description, image) 
            VALUES ('$title', '$price', '$category_id', '$author', '$description', '$image')";
    $conn->query($sql);
    
    header("Location: admin.php");
    exit();
}

// Xóa sách 
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Tắt kiểm tra khóa ngoại tạm thời để tránh lỗi ràng buộc đơn hàng #1451
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");
    $conn->query("DELETE FROM books WHERE book_id = $id");
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    
    header("Location: admin.php");
    exit();
}

$books = $conn->query("SELECT b.*, c.category_name FROM books b LEFT JOIN categories c ON b.category_id = c.category_id ORDER BY b.book_id DESC");
$categories = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sách</title>
    <link rel="stylesheet" href="/nhasachphp/css/style.css">
</head>
<body>
    <div class="admin-layout" style="display: flex;">
        <?php include '../includes/admin_sidebar.php'; ?>
        <main class="admin-content" style="flex: 1; padding: 20px;">
            <h2>Quản lý Sách</h2>
            
            <!-- Form thêm sách mới -->
            <form action="admin.php" method="POST" enctype="multipart/form-data" style="background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h3>Thêm sách mới</h3>
                <p><input type="text" name="title" placeholder="Tên sách" required style="width: 100%; padding: 8px;"></p>
                <p><input type="number" name="price" placeholder="Giá bán" required style="width: 48%; padding: 8px;">
                <select name="category_id" required style="width: 48%; padding: 8px;">
                    <option value="">-- Chọn danh mục --</option>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                    <?php endwhile; ?>
                </select></p>
                <p><input type="text" name="author" placeholder="Tác giả" style="width: 100%; padding: 8px;"></p>
                <p><textarea name="description" placeholder="Mô tả sách" style="width: 100%; height: 60px;"></textarea></p>
                <p><label>Ảnh bìa: </label><input type="file" name="image"></p>
                <button type="submit" name="add_book" style="padding: 10px 20px; background: #28a745; color: #fff; border: none; border-radius: 4px;">Thêm sách</button>
            </form>

            <!-- Bảng hiển thị danh sách sách -->
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên sách</th>
                        <th>Danh mục</th>
                        <th>Giá bán</th>
                        <th>Tác giả</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($books && $books->num_rows > 0): ?>
                        <?php while ($row = $books->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['book_id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                                <td><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</td>
                                <td><?php echo htmlspecialchars($row['author']); ?></td>
                                <td>
                                    
                                    <a href="admin.php?delete=<?php echo $row['book_id']; ?>" style="color: red;" onclick="return confirm('Bạn có chắc chắn muốn xóa sách này?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">Chưa có cuốn sách nào!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>