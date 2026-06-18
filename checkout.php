<?php session_start(); include 'db.php'; if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
$cart = $conn->query("SELECT * FROM tblCart WHERE user_id = $user_id");
if($cart->num_rows == 0){ header("Location: cart.php"); exit(); }
while($row = $cart->fetch_assoc()){
    $p = $conn->query("SELECT price FROM tblClothes WHERE clothes_id = " . $row['product_id'])->fetch_assoc();
    $total = $p['price'] * $row['quantity'];
    $conn->query("INSERT INTO tblOrder (user_id, product_id, quantity, total_amount) VALUES ($user_id, " . $row['product_id'] . ", " . $row['quantity'] . ", $total)");
}
$conn->query("DELETE FROM tblCart WHERE user_id = $user_id");
header("Location: order_confirmation.php"); exit();
?>