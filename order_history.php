<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_id DESC");
include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <h2>Lịch sử đơn hàng của bạn</h2>
    <?php if ($orders && $orders->num_rows > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff; margin-top: 15px;">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Người nhận</th>
                    <th>Số điện thoại</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><strong style="color: red;"><?php echo number_format($row['total_amount'], 0, ',', '.'); ?>đ</strong></td>
                        <td><strong><?php echo $row['status']; ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="background: #fff; padding: 20px; text-align: center; border-radius: 8px; margin-top: 15px;">
            <p>Bạn chưa có đơn hàng nào!</p>
            <a href="listing.php">Mua sách ngay</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>