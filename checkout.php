<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    
    // Tính tổng tiền
    $tam_tinh = 0;
    $ids_string = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $result = $conn->query("SELECT * FROM books WHERE book_id IN ($ids_string)");
    while ($row = $result->fetch_assoc()) {
        $tam_tinh += $row['price'] * $_SESSION['cart'][$row['book_id']];
    }
    $total = $tam_tinh + 15000;

    // Lưu vào bảng orders
    $sql = "INSERT INTO orders (user_id, fullname, phone, address, total_amount, status) VALUES ('$user_id', '$fullname', '$phone', '$address', '$total', 'Chờ xử lý')";
    if ($conn->query($sql)) {
        $order_id = $conn->insert_id;
        // Lưu chi tiết đơn hàng
        foreach ($_SESSION['cart'] as $b_id => $q) {
            $conn->query("INSERT INTO order_details (order_id, book_id, quantity) VALUES ('$order_id', '$b_id', '$q')");
        }
        unset($_SESSION['cart']); // Xóa giỏ hàng
        echo "<script>alert('Đặt hàng thành công!'); window.location.href='index.php';</script>";
        exit();
    }
}
?>

<div class="container" style="margin-top: 20px; max-width: 600px; background: #fff; padding: 20px; border-radius: 8px;">
    <h2>Thông tin giao hàng</h2>
    <form action="checkout.php" method="POST">
        <p><label>Họ tên:</label><br><input type="text" name="fullname" required style="width: 100%; padding: 8px;"></p>
        <p><label>Số điện thoại:</label><br><input type="text" name="phone" required style="width: 100%; padding: 8px;"></p>
        <p><label>Địa chỉ nhận hàng:</label><br><textarea name="address" required style="width: 100%; height: 80px;"></textarea></p>
        <button type="submit" style="width: 100%; padding: 12px; background: #ff5722; color: #fff; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">Xác nhận đặt hàng</button>
    </form>
</div>
</body>
</html>