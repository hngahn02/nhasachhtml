<?php
$host = "localhost";
$user = "root";          // Tài khoản mặc định của XAMPP
$pass = "";              // Mật khẩu mặc định của XAMPP để trống
$dbname = "web_ban_sach"; // Tên cơ sở dữ liệu của bạn trên phpMyAdmin

// Tạo kết nối tới MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Kiểm tra kết nối nếu có lỗi
if ($conn->connect_error) {
    die("Kết nối CSDL thất bại: " . $conn->connect_error);
}

// Thiết lập bảng mã hiển thị tiếng Việt không bị lỗi font
$conn->set_charset("utf8mb4");
?>