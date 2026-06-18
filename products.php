<?php
include 'db.php';
session_start();
$result = $conn->query("SELECT * FROM tblClothes WHERE is_active = TRUE");
?>
<!DOCTYPE html>
<html>
<head><title>Products - Pastimes</title></head>
<body style="font-family:sans-serif;">
    <div style="background:#222;padding:15px;display:flex;gap:15px;">
        <a href="products.php" style="color:#FFD700;">Products</a>
        <a href="logout.php" style="color:#FFD700;">Logout</a>
    </div>
    <div style="padding:20px;display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
        <?php while($row = $result->fetch_assoc()) { ?>
        <div style="background:white;border:1px solid #ddd;padding:15px;border-radius:10px;">
            <img src="<?php echo htmlspecialchars($row['image_path']); ?>" style="width:100%;height:200px;object-fit:cover;border-radius:5px;">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p><strong>R<?php echo number_format($row['price'], 2); ?></strong></p>
        </div>
        <?php } ?>
    </div>
</body>
</html>