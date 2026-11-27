<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT * FROM books WHERE book_id = $book_id";
$result = $conn->query($sql);
$book = $result->fetch_assoc();

if (!$book) {
    echo "<div class='container'><h3>Không tìm thấy sách!</h3></div>";
    exit();
}
?>

<div class="container" style="margin-top: 30px; background: #fff; padding: 20px; border-radius: 8px;">
    <h2><?php echo htmlspecialchars($book['title']); ?></h2>
    <p><strong>Tác giả:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
    <p><strong>Giá bán:</strong> <span style="color: red; font-size: 20px;"><?php echo number_format($book['price'], 0, ',', '.'); ?>đ</span></p>
    <p><strong>Mô tả:</strong> <?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
    
    <form action="add_to_cart.php" method="GET" style="margin-top: 20px;">
        <input type="hidden" name="id" value="<?php echo $book['book_id']; ?>">
        <label>Số lượng: </label>
        <input type="number" name="qty" value="1" min="1" style="width: 60px;">
        <button type="submit" style="padding: 10px 20px; background: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Thêm vào giỏ hàng</button>
    </form>
</div>
</body>
</html>