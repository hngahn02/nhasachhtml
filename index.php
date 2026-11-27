<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$sql = "SELECT * FROM books ORDER BY book_id DESC LIMIT 8";
$result = $conn->query($sql);
?>

<div class="container" style="margin-top: 20px;">
    <h2>Sách Mới Nổi Bật</h2>
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 20px;">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card" style="background: #fff; padding: 15px; border-radius: 8px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <img src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" style="max-width: 100%; height: 200px; object-fit: cover;">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p style="color: #ff5722; font-weight: bold;"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</p>
                    <a href="detail.php?id=<?php echo $row['book_id']; ?>" style="display: inline-block; padding: 8px 15px; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px;">Xem chi tiết</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Chưa có sản phẩm nào trong cơ sở dữ liệu!</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>