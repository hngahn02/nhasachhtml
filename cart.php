<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $book_id => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                $_SESSION['cart'][$book_id] = $qty;
            } else {
                unset($_SESSION['cart'][$book_id]);
            }
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    unset($_SESSION['cart'][(int)$_GET['id']]);
    header("Location: cart.php");
    exit();
}

$tam_tinh = 0;
$phi_van_chuyen = 15000;
?>

<div class="container" style="margin-top: 20px;">
    <h1>Giỏ hàng của bạn</h1>

    <?php if (!empty($_SESSION['cart'])): ?>
        <form action="cart.php" method="POST">
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>Tên sách</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ids = array_keys($_SESSION['cart']);
                    $ids_string = implode(',', array_map('intval', $ids));
                    $sql = "SELECT * FROM books WHERE book_id IN ($ids_string)";
                    $result = $conn->query($sql);

                    while ($row = $result->fetch_assoc()):
                        $book_id = $row['book_id'];
                        $qty = $_SESSION['cart'][$book_id];
                        $thanh_tien = $row['price'] * $qty;
                        $tam_tinh += $thanh_tien;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</td>
                            <td><input type="number" name="quantity[<?php echo $book_id; ?>]" value="<?php echo $qty; ?>" min="1" style="width: 60px;"></td>
                            <td><?php echo number_format($thanh_tien, 0, ',', '.'); ?>đ</td>
                            <td><a href="cart.php?action=delete&id=<?php echo $book_id; ?>" style="color: red;">Xóa</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div style="margin-top: 15px; text-align: right;">
                <button type="submit" name="update_cart" style="padding: 10px 20px; background: #007bff; color: #fff; border: none; border-radius: 4px;">Cập nhật giỏ hàng</button>
            </div>
        </form>

        <div style="margin-top: 20px; text-align: right; background: #fff; padding: 20px; border-radius: 8px;">
            <h3>Tạm tính: <?php echo number_format($tam_tinh, 0, ',', '.'); ?>đ</h3>
            <h3>Phí vận chuyển: <?php echo number_format($phi_van_chuyen, 0, ',', '.'); ?>đ</h3>
            <h2 style="color: red;">Tổng tiền: <?php echo number_format($tam_tinh + $phi_van_chuyen, 0, ',', '.'); ?>đ</h2>
            <a href="checkout.php" style="display: inline-block; padding: 12px 30px; background: #28a745; color: #fff; text-decoration: none; border-radius: 4px;">Thanh toán</a>
        </div>
    <?php else: ?>
        <p>Giỏ hàng đang trống!</p>
    <?php endif; ?>
</div>
</body>
</html>