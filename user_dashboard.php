<?php session_start(); include 'db.php'; if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); } 
$user_id = $_SESSION['user_id']; $stmt = $conn->prepare("SELECT * FROM tblUser WHERE user_id = ?"); $stmt->bind_param("i", $user_id); $stmt->execute(); $user = $stmt->get_result()->fetch_assoc(); ?>
<!DOCTYPE html>
<html><head><title>Dashboard - Pastimes</title><link rel="stylesheet" href="css/styling.css"></head>
<body>
<nav class="navbar">
    <a href="shop.php" class="brand">Pastimes <span>.</span></a>
    <div class="nav-links">
        <a href="shop.php">Shop</a>
        <a href="cart.php">Cart</a>
        <a href="seller_request.php">Request to Sell</a>
        <a href="logout.php" class="btn-nav">Logout</a>
    </div>
</nav>
<div class="container" style="text-align:center;padding-top:50px;">
    <h1>Welcome, <?php echo htmlspecialchars($user['full_name']); ?></h1>
    <p>You are successfully logged in.</p>
</div>
</body>
</html>