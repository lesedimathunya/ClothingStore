<?php include 'db.php'; $error = ""; $success = ""; $fullname = $username = $email = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']); $username = trim($_POST['username']); $email = trim($_POST['email']);
    $password = $_POST['password']; $confirm = $_POST['confirm_password'];
    if (empty($fullname) || empty($username) || empty($email) || empty($password) || empty($confirm)) { $error = "All fields required!"; }
    elseif ($password !== $confirm) { $error = "Passwords do not match!"; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = "Invalid email address."; }
    else {
        $check = $conn->prepare("SELECT * FROM tblUser WHERE username = ? OR email = ?"); $check->bind_param("ss", $username, $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) { $error = "Username or email already exists!"; }
        else {
            $hashed = md5($password);
            $stmt = $conn->prepare("INSERT INTO tblUser (username, email, password_hash, full_name, status, user_type) VALUES (?, ?, ?, ?, 'pending', 'customer')");
            $stmt->bind_param("ssss", $username, $email, $hashed, $fullname);
            if ($stmt->execute()) { $success = "Registered! Please wait for admin verification."; $fullname = $username = $email = ""; }
            else { $error = "Registration failed."; }
        }
    }
}
?>
<!DOCTYPE html>
<html><head><title>Register - Pastimes</title><link rel="stylesheet" href="css/styling.css"></head>
<body>
<div class="auth-wrapper public-bg">
    <div class="auth-card">
        <div class="auth-header public-gradient">
            <h2>Create Account</h2><p>Join our community</p>
        </div>
        <div class="auth-form-container">
            <?php if($error){ ?><div class="error"><?php echo $error; ?></div><?php } ?>
            <?php if($success){ ?><div class="success"><?php echo $success; ?></div><?php } ?>
            <form method="POST">
                <div class="form-group"><label>Full Name</label><input type="text" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>" required></div>
                <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <div class="form-group"><label>Confirm Password</label><input type="password" name="confirm_password" required></div>
                <button type="submit" class="btn-auth public-btn">Register</button>
            </form>
            <div class="auth-footer"><p>Already a member? <a href="login.php">Sign in</a></p></div>
        </div>
    </div>
</div>
</body>
</html>