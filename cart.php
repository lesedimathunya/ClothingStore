<?php session_start(); include 'db.php'; if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit(); }

// ===== HANDLE USER ACTIONS =====
if (isset($_GET['verify'])) { $conn->query("UPDATE tblUser SET status = 'verified' WHERE user_id = " . $_GET['verify']); header("Location: Admin.php"); exit(); }
if (isset($_GET['reject'])) { $conn->query("UPDATE tblUser SET status = 'rejected' WHERE user_id = " . $_GET['reject']); header("Location: Admin.php"); exit(); }
if (isset($_GET['delete_user'])) { $conn->query("DELETE FROM tblUser WHERE user_id = " . $_GET['delete_user']); header("Location: Admin.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $conn->query("UPDATE tblUser SET username = '" . $_POST['username'] . "', email = '" . $_POST['email'] . "', full_name = '" . $_POST['fullname'] . "' WHERE user_id = " . $_POST['user_id']);
    header("Location: Admin.php"); exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $conn->query("INSERT INTO tblUser (username, email, password_hash, full_name, status, user_type) VALUES ('" . $_POST['username'] . "', '" . $_POST['email'] . "', MD5('" . $_POST['password'] . "'), '" . $_POST['fullname'] . "', 'verified', 'customer')");
    header("Location: Admin.php"); exit();
}

// ===== HANDLE CLOTHING ACTIONS =====
if (isset($_GET['delete_clothes'])) { $conn->query("DELETE FROM tblClothes WHERE clothes_id = " . $_GET['delete_clothes']); header("Location: Admin.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_clothes'])) {
    $conn->query("INSERT INTO tblClothes (name, brand, description, price, image_path) VALUES ('" . $_POST['name'] . "', '" . $_POST['brand'] . "', '" . $_POST['description'] . "', " . $_POST['price'] . ", '" . $_POST['image_path'] . "')");
    header("Location: Admin.php"); exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_clothes'])) {
    $conn->query("UPDATE tblClothes SET name='" . $_POST['name'] . "', brand='" . $_POST['brand'] . "', description='" . $_POST['description'] . "', price=" . $_POST['price'] . ", image_path='" . $_POST['image_path'] . "' WHERE clothes_id=" . $_POST['clothes_id']);
    header("Location: Admin.php"); exit();
}
?>
<!DOCTYPE html>
<html><head><title>Admin Panel - Pastimes</title><link rel="stylesheet" href="css/styling.css"></head>
<body>
<nav class="admin-navbar">
    <h2>Pastimes Admin</h2>
    <div>
        <a href="shop.php">View Store</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>
<div class="container">
    <div class="admin-stats">
        <div class="admin-stat-card">
            <div class="admin-stat-number"><?php echo $conn->query("SELECT COUNT(*) as count FROM tblUser")->fetch_row()[0]; ?></div>
            <div class="admin-stat-label">Total Customers</div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-number" style="color:#ff9800;"><?php echo $conn->query("SELECT COUNT(*) as count FROM tblUser WHERE status='pending'")->fetch_row()[0]; ?></div>
            <div class="admin-stat-label">Pending Verifications</div>
        </div>
    </div>

    <div class="admin-section-title">
        <h2>Customer Management</h2>
        <button class="admin-btn-add" onclick="document.getElementById('addUserModal').style.display='block'">Add User</button>
    </div>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Full Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $users = $conn->query("SELECT * FROM tblUser"); while($u = $users->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $u['user_id']; ?></td>
            <td><?php echo htmlspecialchars($u['username']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo htmlspecialchars($u['full_name']); ?></td>
            <td>
                <?php if($u['status']=='pending'){ ?>
                    <span class="status-pending">Pending</span>
                <?php }elseif($u['status']=='verified'){ ?>
                    <span class="status-verified">Verified</span>
                <?php }else{ ?>
                    <span class="status-rejected">Rejected</span>
                <?php } ?>
            </td>
            <td>
                <button class="admin-btn-edit" onclick="editUser(<?php echo $u['user_id']; ?>, '<?php echo $u['username']; ?>', '<?php echo $u['email']; ?>', '<?php echo $u['full_name']; ?>')">Edit</button>
                <?php if($u['status']=='pending'){ ?>
                    <a href="?verify=<?php echo $u['user_id']; ?>" class="admin-btn-verify">Verify</a>
                <?php } ?>
                <a href="?delete_user=<?php echo $u['user_id']; ?>" class="admin-btn-delete" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="admin-section-title">
        <h2>Clothing Management</h2>
        <button class="admin-btn-add" onclick="document.getElementById('addClothesModal').style.display='block'">Add Clothing</button>
    </div>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Brand</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $clothes = $conn->query("SELECT * FROM tblClothes"); while($c = $clothes->fetch_assoc()){ ?>
        <tr>
            <td><img src="<?php echo $c['image_path']; ?>" style="width:50px;height:50px;object-fit:cover;border-radius:5px;"></td>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td><?php echo htmlspecialchars($c['brand']); ?></td>
            <td>R<?php echo number_format($c['price'], 2); ?></td>
            <td>
                <button class="admin-btn-edit" onclick="editClothes(<?php echo $c['clothes_id']; ?>, '<?php echo $c['name']; ?>', '<?php echo $c['brand']; ?>', '<?php echo $c['description']; ?>', <?php echo $c['price']; ?>, '<?php echo $c['image_path']; ?>')">Edit</button>
                <a href="?delete_clothes=<?php echo $c['clothes_id']; ?>" class="admin-btn-delete" onclick="return confirm('Delete this item?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- ADD USER MODAL -->
<div id="addUserModal" class="admin-modal">
    <div class="admin-modal-content">
        <span class="close" onclick="document.getElementById('addUserModal').style.display='none'">&times;</span>
        <h3>Add User</h3>
        <form method="POST">
            <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Full Name</label><input type="text" name="fullname" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <button type="submit" name="add_user" class="admin-btn-submit">Add User</button>
        </form>
    </div>
</div>

<!-- UPDATE USER MODAL -->
<div id="editUserModal" class="admin-modal">
    <div class="admin-modal-content">
        <span class="close" onclick="document.getElementById('editUserModal').style.display='none'">&times;</span>
        <h3>Update User</h3>
        <form method="POST">
            <input type="hidden" name="user_id" id="edit_user_id">
            <div class="form-group"><label>Username</label><input type="text" name="username" id="edit_username" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" id="edit_email" required></div>
            <div class="form-group"><label>Full Name</label><input type="text" name="fullname" id="edit_fullname" required></div>
            <button type="submit" name="update_user" class="admin-btn-submit">Update User</button>
        </form>
    </div>
</div>

<!-- ADD CLOTHING MODAL -->
<div id="addClothesModal" class="admin-modal">
    <div class="admin-modal-content">
        <span class="close" onclick="document.getElementById('addClothesModal').style.display='none'">&times;</span>
        <h3>Add Clothing</h3>
        <form method="POST">
            <div class="form-group"><label>Item Name</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Brand</label><input type="text" name="brand" required></div>
            <div class="form-group"><label>Description</label><input type="text" name="description" required></div>
            <div class="form-group"><label>Price (R)</label><input type="number" step="0.01" name="price" required></div>
            <div class="form-group"><label>Image Path</label><input type="text" name="image_path" placeholder="images/example.jpg" required></div>
            <button type="submit" name="add_clothes" class="admin-btn-submit">Add Clothing</button>
        </form>
    </div>
</div>

<!-- UPDATE CLOTHING MODAL -->
<div id="editClothesModal" class="admin-modal">
    <div class="admin-modal-content">
        <span class="close" onclick="document.getElementById('editClothesModal').style.display='none'">&times;</span>
        <h3>Update Clothing</h3>
        <form method="POST">
            <input type="hidden" name="clothes_id" id="edit_clothes_id">
            <div class="form-group"><label>Item Name</label><input type="text" name="name" id="edit_clothes_name" required></div>
            <div class="form-group"><label>Brand</label><input type="text" name="brand" id="edit_clothes_brand" required></div>
            <div class="form-group"><label>Description</label><input type="text" name="description" id="edit_clothes_desc" required></div>
            <div class="form-group"><label>Price (R)</label><input type="number" step="0.01" name="price" id="edit_clothes_price" required></div>
            <div class="form-group"><label>Image Path</label><input type="text" name="image_path" id="edit_clothes_image" required></div>
            <button type="submit" name="update_clothes" class="admin-btn-submit">Update Clothing</button>
        </form>
    </div>
</div>

<script>
function editUser(id, u, e, n) { 
    document.getElementById('edit_user_id').value = id; 
    document.getElementById('edit_username').value = u; 
    document.getElementById('edit_email').value = e; 
    document.getElementById('edit_fullname').value = n; 
    document.getElementById('editUserModal').style.display = 'block'; 
}
function editClothes(id, n, b, d, p, i) { 
    document.getElementById('edit_clothes_id').value = id; 
    document.getElementById('edit_clothes_name').value = n; 
    document.getElementById('edit_clothes_brand').value = b; 
    document.getElementById('edit_clothes_desc').value = d; 
    document.getElementById('edit_clothes_price').value = p; 
    document.getElementById('edit_clothes_image').value = i; 
    document.getElementById('editClothesModal').style.display = 'block'; 
}
window.onclick = function(e) { 
    if(e.target.className === 'admin-modal') { 
        e.target.style.display = 'none'; 
    } 
}
</script>
</body>
</html>