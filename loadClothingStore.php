<?php
$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$conn->query("DROP DATABASE IF EXISTS ClothingStore");
echo "Database dropped successfully<br>";

$conn->query("CREATE DATABASE ClothingStore");
echo "Database created successfully<br>";

$conn->select_db("ClothingStore");

$sql = file_get_contents("database_structure.sql");
if ($conn->multi_query($sql)) {
    echo "Tables and data created successfully!<br>";
} else {
    echo "Error: " . $conn->error;
}
echo "<br><a href='login.php'>Go to Login Page</a>";
?>