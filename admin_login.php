<?php session_start(); include 'db.php'; 
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
if (!isset($_POST['product_id'])) { header("Location: shop.php"); exit(); }
$user_id = $_SESSION['user_id']; $product_id = $_POST['product_id']; $quantity = 1;
$check = $conn->prepare("SELECT cart_id, quantity FROM tblCart WHERE user_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id); $check->execute();
if ($check->get_result()->num_rows > 0) {
    $conn->query("UPDATE tblCart SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $product_id");
} else {
    $conn->query("INSERT INTO tblCart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
}
header("Location: cart.php"); exit();
?>