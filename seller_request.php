<?php session_start(); include 'db.php'; 
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$message = "";
if (isset($_POST['submit_request'])) {
    $conn->query("INSERT INTO tblSellerRequests (user_id, item_name, brand, description, price, image_path) VALUES (" . $_SESSION['user_id'] . ", '" . $_POST['item_name'] . "', '" . $_POST['brand'] . "', '" . $_POST['description'] . "', " . $_POST['price'] . ", '" . $_POST['image_path'] . "')");
    $message = "✅ Your request to sell has been sent to the admin!";
}
?>
<!DOCTYPE html>
<html><head><title>Request to Sell - Pastimes</title><link rel="stylesheet" href="css/styling.css"></head>
<body>
<nav class="navbar"><a href="shop.php" class="brand">Pastimes <span>.</span></a>
    <div class="nav-links"><a href="shop.php">Shop</a><a href="cart.php">Cart</a><a href="user_dashboard.php">Dashboard</a><a href="logout.php" class="btn-nav">Logout</a></div>
</nav>
<div class="container" style="max-width:600px;">
    <div class="shop-header"><h1>Request to Sell</h1><p>Submit your item for admin approval</p></div>
    <?php if($message){ ?><div style="background:#e8f5e9;color:#2e7d32;padding:12px;border-radius:8px;margin-bottom:15px;"><?php echo $message; ?></div><?php } ?>
    <form method="POST" style="background:#fff;padding:25px;border-radius:12px;border:1px solid #f0f0f0;">
        <div class="form-group"><label>Item Name</label><input type="text" name="item_name" required></div>
        <div class="form-group"><label>Brand</label><input type="text" name="brand" required></div>
        <div class="form-group"><label>Description</label><input type="text" name="description" required></div>
        <div class="form-group"><label>Price (R)</label><input type="number" step="0.01" name="price" required></div>
        <div class="form-group"><label>Image Path</label><input type="text" name="image_path" placeholder="images/example.jpg" required></div>
        <button type="submit" name="submit_request" class="btn-primary">Submit Request</button>
    </form>
</div>
</body>
</html>