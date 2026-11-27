<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "INSERT INTO users (username, password, fullname, email, role) VALUES ('$username', '$password', '$fullname', '$email', 'customer')";
    if ($conn->query($sql)) {
        echo "<script>alert('Đăng ký thành công!'); window.location.href='login.php';</script>";
    } else {
        $error = "Tài khoản hoặc Email đã tồn tại!";
    }
}
include 'includes/header.php';
?>

<div class="container" style="max-width: 400px; margin-top: 40px; background: #fff; padding: 20px; border-radius: 8px;">
    <h2>Đăng ký tài khoản</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form action="register.php" method="POST">
        <p><label>Tên đăng nhập:</label><input type="text" name="username" required style="width: 100%; padding: 8px;"></p>
        <p><label>Mật khẩu:</label><input type="password" name="password" required style="width: 100%; padding: 8px;"></p>
        <p><label>Họ và tên:</label><input type="text" name="fullname" required style="width: 100%; padding: 8px;"></p>
        <p><label>Email:</label><input type="email" name="email" required style="width: 100%; padding: 8px;"></p>
        <button type="submit" style="width: 100%; padding: 10px; background: #28a745; color: #fff; border: none; border-radius: 4px;">Đăng ký</button>
    </form>
</div>
</body>
</html>