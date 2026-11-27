<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Cập nhật thông tin cá nhân
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $sql = "UPDATE users SET fullname = '$fullname', email = '$email', phone = '$phone' WHERE user_id = $user_id";
    if ($conn->query($sql)) {
        $_SESSION['fullname'] = $fullname;
        $message = "Cập nhật thông tin thành công!";
    }
}

$user = $conn->query("SELECT * FROM users WHERE user_id = $user_id")->fetch_assoc();
include 'includes/header.php';
?>

<div class="container" style="max-width: 500px; margin-top: 30px; background: #fff; padding: 20px; border-radius: 8px;">
    <h2>Thông tin tài khoản</h2>
    <?php if ($message) echo "<p style='color: green;'>$message</p>"; ?>
    <form action="profile.php" method="POST">
        <p><label>Tên đăng nhập:</label><br><input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled style="width: 100%; padding: 8px; background: #eee;"></p>
        <p><label>Họ và tên:</label><br><input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required style="width: 100%; padding: 8px;"></p>
        <p><label>Email:</label><br><input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required style="width: 100%; padding: 8px;"></p>
        <p><label>Số điện thoại:</label><br><input type="text" name="phone" value="<?php echo htmlspecialchars(isset($user['phone']) ? $user['phone'] : ''); ?>" style="width: 100%; padding: 8px;"></p>
        <button type="submit" style="padding: 10px 20px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Lưu thay đổi</button>
        <a href="order_history.php" style="margin-left: 15px; color: #28a745;">Xem lịch sử mua hàng ➔</a>
    </form>
</div>
</body>
</html>