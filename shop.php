<?php session_start(); include 'db.php';
$products = []; $result = $conn->query("SELECT * FROM tblClothes WHERE is_active = TRUE");
if ($result) { while ($row = $result->fetch_assoc()) { $products[] = $row; } }
$cartCount = 0;
if (isset($_SESSION['user_id'])) {
    $countStmt = $conn->prepare("SELECT COUNT(*) as count FROM tblCart WHERE user_id = ?");
    $countStmt->bind_param("i", $_SESSION['user_id']); $countStmt->execute();
    $cartCount = $countStmt->get_result()->fetch_assoc()['count'] ?? 0; $countStmt->close();
}
?>
<!DOCTYPE html>
<html><head><title>Shop - Pastimes</title><link rel="stylesheet" href="css/styling.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head>
<body>
<nav class="navbar">
    <a href="shop.php" class="brand">Pastimes <span>.</span></a>
    <div class="nav-links">
        <a href="shop.php">Shop</a>
        <a href="cart.php"><i class="fa-solid fa-bag-shopping"></i> <?php if($cartCount > 0){ ?><span class="badge"><?php echo $cartCount; ?></span><?php } ?></a>
        <?php if(isset($_SESSION['user_id'])){ ?><a href="user_dashboard.php">Dashboard</a><a href="logout.php" class="btn-nav">Logout</a><?php }else{ ?><a href="login.php" class="btn-nav">Login</a><?php } ?>
    </div>
</nav>
<div class="container">
    <div class="shop-header"><h1 class="shop-title">Shop pre-loved luxury</h1><p class="shop-subtitle">Every piece tells a story</p></div>
    <div class="product-grid">
        <?php if(empty($products)){ ?><p style="grid-column:1/-1; text-align:center; padding:40px; color:#666;">No items available.</p><?php }else{ ?>
        <?php foreach($products as $p){ ?>
        <div class="product-card">
            <div class="product-image"><img src="<?php echo htmlspecialchars($p['image_path']); ?>"></div>
            <div class="product-info">
                <div class="product-brand"><?php echo htmlspecialchars($p['brand']); ?></div>
                <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                <div class="product-price">R<?php echo number_format($p['price'], 2); ?></div>
                <?php if(isset($_SESSION['user_id'])){ ?>
                <form method="POST" action="add_to_cart.php" class="product-actions">
                    <input type="hidden" name="product_id" value="<?php echo $p['clothes_id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-primary"><i class="fa-solid fa-bag-shopping"></i> Add</button>
                </form>
                <?php }else{ ?><a href="login.php" class="btn-primary" style="text-decoration:none; display:block;"><i class="fa-solid fa-user"></i> Login to buy</a><?php } ?>
            </div>
        </div>
        <?php } } ?>
    </div>
</div>
<footer>
    <div class="footer-grid">
        <div><h4>Pastimes</h4><p style="color:#666;">Secondhand luxury. <br>Curated with care.</p></div>
        <div><h4>Shop</h4><a href="shop.php">All Items</a><a href="#">Women</a><a href="#">Men</a></div>
        <div><h4>Support</h4><a href="#">FAQ</a><a href="#">Shipping</a><a href="#">Returns</a></div>
        <div><h4>Follow</h4><a href="#">Instagram</a><a href="#">Facebook</a><a href="#">Twitter</a></div>
    </div>
    <p class="copyright">© 2026 Pastimes. All rights reserved.</p>
</footer>
</body>
</html>