<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$where = "WHERE 1=1";
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);
    $where .= " AND (title LIKE '%$q%' OR author LIKE '%$q%')";
}
if (isset($_GET['cat']) && !empty($_GET['cat'])) {
    $cat_id = (int)$_GET['cat'];
    $where .= " AND category_id = $cat_id";
}

$sql = "SELECT * FROM books $where ORDER BY book_id DESC";
$result = $conn->query($sql);
?>

<div class="container" style="margin-top: 20px;">
    <h1>Danh sách sản phẩm</h1>
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 20px;">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card" style="background: #fff; padding: 15px; border-radius: 8px; text-align: center;">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p style="color: #ff5722; font-weight: bold;"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</p>
                    <a href="add_to_cart.php?id=<?php echo $row['book_id']; ?>" style="padding: 8px 15px; background: #28a745; color: #fff; text-decoration: none; border-radius: 4px;">Thêm vào giỏ</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Không tìm thấy sách phù hợp!</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>