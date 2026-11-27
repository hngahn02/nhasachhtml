<?php
session_start();
include '../includes/db.php';

// Thống kê doanh thu
$total_revenue = $conn->query("SELECT SUM(total_amount) as revenue FROM orders WHERE status = 'Đã hoàn thành'")->fetch_assoc()['revenue'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_books = $conn->query("SELECT COUNT(*) as count FROM books")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo Thống kê</title>
    <link rel="stylesheet" href="/nhasachphp/css/style.css">
</head>
<body>
    <div class="admin-layout" style="display: flex;">
        <?php include '../includes/admin_sidebar.php'; ?>

        <main class="admin-content" style="flex: 1; padding: 20px;">
            <h2>Báo cáo Thống kê Tổng quan</h2>
            <div style="display: flex; gap: 20px; margin-top: 20px;">
                <div style="background: #4CAF50; color: #fff; padding: 20px; border-radius: 8px; flex: 1;">
                    <h3>Tổng doanh thu</h3>
                    <p style="font-size: 24px; font-weight: bold;"><?php echo number_format($total_revenue ? $total_revenue : 0, 0, ',', '.'); ?>đ</p>
                </div>
                <div style="background: #2196F3; color: #fff; padding: 20px; border-radius: 8px; flex: 1;">
                    <h3>Tổng số đơn hàng</h3>
                    <p style="font-size: 24px; font-weight: bold;"><?php echo $total_orders; ?></p>
                </div>
                <div style="background: #FF9800; color: #fff; padding: 20px; border-radius: 8px; flex: 1;">
                    <h3>Số lượng đầu sách</h3>
                    <p style="font-size: 24px; font-weight: bold;"><?php echo $total_books; ?></p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>