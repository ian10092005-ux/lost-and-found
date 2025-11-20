<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = $_SESSION['username'] ?? null;

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id_to_edit = intval($_GET['id']);

// Fetch the user info
$result = mysqli_query($conn, "SELECT * FROM register WHERE rid='$user_id_to_edit'");
if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: manage_users.php");
    exit();
}

$user = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['update_user'])) {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);
    $new_role = $_POST['role'];

    // TIP email validation
    if (!preg_match("/^m[a-z]+@tip\.edu\.ph$/", $new_email)) {
        echo "<script>alert('Email must be a TIP email (m...@tip.edu.ph)');</script>";
    } else {
        // Update the user
        $update = mysqli_query($conn, "UPDATE register SET rusername='$new_username', remail='$new_email', role='$new_role' WHERE rid='$user_id_to_edit'");

        if ($update) {
            echo "<script>
                alert('User updated successfully');
                window.location.replace('manage_users.php');
            </script>";
            exit();
        } else {
            echo "<script>alert('Error updating user');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User - Admin Panel</title>
    <link rel="stylesheet" href="manage_users.css">
</head>
<body>
<!-- TOPBAR -->
<div class="topbar">
    <div class="logo-section">
        <img src="TIP logo.png" alt="TIP Logo">
        <span>Lost and Found</span>
    </div>

    <?php if ($username): ?>
    <div class="dropdown">
        <button class="dropbtn"><?php echo htmlspecialchars($username); ?> ▾</button>
        <div class="dropdown-content">
            <a href="homepage.php">Homepage</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- MAIN CONTAINER -->
<div class="main-container">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="manage_users.php" class="active">Manage Users</a>
        <a href="manage_listings.php">Manage Listings</a>
        <a href="trashbin.php">Trashbin</a>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h2 class="center-header">Edit User</h2>
        <a href="manage_users.php" class="back-btn">← Back</a>
        <form method="POST">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required value="<?php echo htmlspecialchars($user['rusername']); ?>">

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($user['remail']); ?>">

            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="admin" <?php if ($user['role'] === 'admin') echo "selected"; ?>>Admin</option>
                <option value="user" <?php if ($user['role'] === 'user') echo "selected"; ?>>User</option>
            </select>

            <button type="submit" name="update_user">Update User</button>
        </form>
    </div>
</div>
</body>
</html>
