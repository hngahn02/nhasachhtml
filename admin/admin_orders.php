<?php
session_start();
include '../includes/db.php';

// Cập nhật trạng thái đơn hàng
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status = '$status' WHERE order_id = $order_id");
}

$orders = $conn->query("SELECT * FROM orders ORDER BY order_id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đơn hàng</title>
    <link rel="stylesheet" href="/nhasachphp/css/style.css">
</head>
<body>
    <div class="admin-layout" style="display: flex;">
        <?php include '../includes/admin_sidebar.php'; ?>

        <main class="admin-content" style="flex: 1; padding: 20px;">
            <h2>Danh sách Đơn hàng</h2>
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff;">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Số điện thoại</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders && $orders->num_rows > 0): ?>
                        <?php while ($row = $orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['order_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo number_format($row['total_amount'], 0, ',', '.'); ?>đ</td>
                                <td><strong><?php echo $row['status']; ?></strong></td>
                                <td>
                                    <form action="admin_orders.php" method="POST" style="margin: 0; padding: 0;">
                                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                        <select name="status">
                                            <option value="Chờ xử lý">Chờ xử lý</option>
                                            <option value="Đang giao">Đang giao</option>
                                            <option value="Đã hoàn thành">Đã hoàn thành</option>
                                            <option value="Đã hủy">Đã hủy</option>
                                        </select>
                                        <button type="submit" name="update_status">Lưu</button>
                                    </form>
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