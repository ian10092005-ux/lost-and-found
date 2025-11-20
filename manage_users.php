<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? null;

// Fetch active users
$result = mysqli_query($conn, "SELECT rid, rusername, remail, role FROM register WHERE status='active'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin Panel</title>
    <link rel="stylesheet" href="manage_users.css">
</head>
<body>

<!-- 🔝 Topbar -->
<div class="topbar">
    <div class="logo-section">
        <img src="TIP logo.png" alt="TIP Logo">
        <span>TIP Lost & Found Admin</span>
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

<!-- 🧭 Main Container -->
<div class="main-container">
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_listings.php">Manage Listings</a>
        <a href="manage_users.php" class="active">Manage Users</a>
        <a href="trashbin.php">Trash Bin</a>
    </div>

    <div class="content">
        <h2>Manage Users</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['rid']; ?></td>
                    <td><?php echo htmlspecialchars($row['rusername']); ?></td>
                    <td><?php echo htmlspecialchars($row['remail']); ?></td>
                    <td><?php echo ucfirst($row['role']); ?></td>
                    <td>
                        <a href="edit_user.php?id=<?php echo $row['rid']; ?>" class="edit-icon">✏️</a>
                        <a href="trash_user.php?id=<?php echo $row['rid']; ?>" onclick="return confirm('Move user to Trashbin?')" class="delete-icon">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
