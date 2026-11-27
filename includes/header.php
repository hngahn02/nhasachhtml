<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>BookStore - Nhà Sách Trực Tuyến</title>
    <link rel="stylesheet" href="/nhasachphp/css/style.css">
</head>
<body>
    <header>
        <div class="header-top">
            <div class="container">
                <a href="/nhasachphp/index.php" class="logo">📚 BookStore</a>
                <form action="/nhasachphp/listing.php" method="GET" class="search-bar">
                    <input type="text" name="q" placeholder="Tìm kiếm tên sách, tác giả..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit">Tìm</button>
                </form>
                <div class="header-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span>Xin chào, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong></span>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="/nhasachphp/admin/admin.php" style="color: red;">Quản trị</a>
                        <?php endif; ?>
                        <a href="/nhasachphp/logout.php">Đăng xuất</a>
                    <?php else: ?>
                        <a href="/nhasachphp/login.php">Đăng nhập</a>
                        <a href="/nhasachphp/register.php">Đăng ký</a>
                    <?php endif; ?>
                    <a href="/nhasachphp/cart.php">🛒 Giỏ hàng (<?php echo $cart_count; ?>)</a>
                </div>
            </div>
        </div>
    </header>