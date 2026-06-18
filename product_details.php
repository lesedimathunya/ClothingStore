<?php
session_start();
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM tblClothes WHERE clothes_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) { die("Product not found."); }
$product = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title><?php echo htmlspecialchars($product['name']); ?> - Pastimes</title></head>
<body style="font-family:sans-serif;padding:20px;">
    <a href="shop.php">← Back to Shop</a>
    <div style="display:flex;gap:40px;margin-top:20px;">
        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" style="width:400px;height:400px;object-fit:cover;border-radius:10px;">
        <div>
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p><strong>Brand:</strong> <?php echo htmlspecialchars($product['brand']); ?></p>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
            <p><strong>Condition:</strong> <?php echo htmlspecialchars($product['condition_status']); ?></p>
            <p style="font-size:2rem;color:#e94560;font-weight:bold;">R<?php echo number_format($product['price'], 2); ?></p>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
        </div>
    </div>
</body>
</html>