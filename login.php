<?php
session_start(); include 'db.php';
$error = ""; $username = "";
if (isset($_SESSION['user_id'])) { header("Location: user_dashboard.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']); $password = md5($_POST['password']);
    $stmt = $conn->prepare("SELECT * FROM tblUser WHERE username = ? AND password_hash = ?");
    $stmt->bind_param("ss", $username, $password); $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if ($user['status'] == 'verified') {
            $_SESSION['user_id'] = $user['user_id']; $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name']; $_SESSION['user_type'] = $user['user_type'];
            header("Location: user_dashboard.php"); exit();
        } else { $error = "Account pending approval."; }
    } else { $error = "Invalid credentials."; }
}
?>
<!DOCTYPE html>
<html><head><title>Login - Pastimes</title><link rel="stylesheet" href="css/styling.css"></head>
<body>
<div class="auth-wrapper public-bg">
    <div class="auth-card">
        <div class="auth-header public-gradient">
            <h2>Welcome Back</h2><p>Sign in to your account</p>
        </div>
        <div class="auth-form-container">
            <?php if($error){ ?><div class="error"><?php echo $error; ?></div><?php } ?>
            <form method="POST">
                <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <button type="submit" class="btn-auth public-btn">Sign In</button>
            </form>
            <div class="auth-footer"><p>Don't have an account? <a href="register.php">Create one</a></p></div>
        </div>
    </div>
</div>
</body>
</html>