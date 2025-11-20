<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? null;

// Handle Restore
if (isset($_GET['restore_id'])) {
    $rid = intval($_GET['restore_id']);
    mysqli_query($conn, "UPDATE register SET status='active' WHERE rid=$rid");
    $_SESSION['toast'] = "User restored successfully!";
    header("Location: trashbin.php");
    exit();
}

// Handle Permanent Delete
if (isset($_GET['delete_id'])) {
    $rid = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM register WHERE rid=$rid");
    $_SESSION['toast'] = "User permanently deleted!";
    header("Location: trashbin.php");
    exit();
}

// Fetch deleted users
$result = mysqli_query($conn, "SELECT rid, rusername, remail, role FROM register WHERE status='deleted' ORDER BY rid DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trash Bin | Admin Panel</title>
    <link rel="stylesheet" href="manage_users.css">
    <style>
        /* Toast style */
        .toast {
            background: #333;
            color: #fff;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
            width: fit-content;
            margin: 10px auto 20px auto;
            opacity: 1;
            transition: opacity 0.5s ease;
        }

        /* ✅ Restore & Delete buttons only (updated) */
        .restore-btn,
        .delete-btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .restore-btn {
            background-color: #2ecc71;
            color: white;
            border: 2px solid #27ae60;
        }

        .restore-btn:hover {
            background-color: #27ae60;
            transform: scale(1.05);
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            border: 2px solid #c0392b;
            margin-left: 8px;
        }

        .delete-btn:hover {
            background-color: #c0392b;
            transform: scale(1.05);
        }
    </style>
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
        <a href="manage_users.php">Manage Users</a>
        <a href="trashbin.php" class="active">Trash Bin</a>
    </div>

    <div class="content">
        <h2>Trash Bin</h2>

        <?php if (isset($_SESSION['toast'])): ?>
            <div class="toast" id="toast"><?php echo $_SESSION['toast']; unset($_SESSION['toast']); ?></div>
        <?php endif; ?>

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
                        <a href="trashbin.php?restore_id=<?php echo $row['rid']; ?>" class="restore-btn">♻️ Restore</a>
                        <a href="trashbin.php?delete_id=<?php echo $row['rid']; ?>" onclick="return confirm('Permanently delete this user?')" class="delete-btn">🗑️ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Auto-hide toast after 3 seconds
    const toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => { toast.style.opacity = '0'; }, 3000);
        setTimeout(() => { toast.remove(); }, 3500);
    }
</script>

</body>
</html>
