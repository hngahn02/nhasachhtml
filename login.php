<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit();
        }
    }
    $error = "Tài khoản hoặc mật khẩu không chính xác!";
}
include 'includes/header.php';
?>

<div class="container" style="max-width: 400px; margin-top: 40px; background: #fff; padding: 20px; border-radius: 8px;">
    <h2>Đăng nhập</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form action="login.php" method="POST">
        <p><label>Tên đăng nhập:</label><input type="text" name="username" required style="width: 100%; padding: 8px;"></p>
        <p><label>Mật khẩu:</label><input type="password" name="password" required style="width: 100%; padding: 8px;"></p>
        <button type="submit" style="width: 100%; padding: 10px; background: #007bff; color: #fff; border: none; border-radius: 4px;">Đăng nhập</button>
    </form>
</div>
</body>
</html>