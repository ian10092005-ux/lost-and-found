<?php
session_start();
include 'config.php';

// ✅ Admin access check
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// ✅ Fetch matched items (JOIN lost_items + found_reports)
$query = "
    SELECT 
        m.id AS match_id,
        l.item_name AS lost_item_name,
        f.item_name AS found_item_name,
        l.email AS lost_email,
        f.email AS found_email,
        l.contact AS lost_contact,
        f.contact AS found_contact,
        m.status,
        m.matched_at AS created_at
    FROM matched_items m
    JOIN lost_items l ON m.lost_item_id = l.id
    JOIN found_reports f ON m.found_item_id = f.id
    ORDER BY m.matched_at DESC
";


$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Matched Items</title>
<link rel="stylesheet" href="manage_users.css">
<style>
/* Style from your reference layout */
.action-btn {
  display: inline-block;
  padding: 8px 14px;
  border-radius: 6px;
  font-weight: bold;
  text-decoration: none;
  font-size: 14px;
  margin: 3px;
  border: 2px solid transparent;
  transition: all 0.3s ease;
}
.email-btn {
  background-color: #3498db;
  color: #fff;
  border-color: #2980b9;
}
.email-btn:hover {
  background-color: #2980b9;
  transform: scale(1.05);
}
.return-btn {
  background-color: #27ae60;
  color: #fff;
  border-color: #1e8449;
}
.return-btn:hover {
  background-color: #1e8449;
  transform: scale(1.05);
}
.status-returned {
  background-color: #2ecc71;
  color: #000;
  padding: 6px 12px;
  border-radius: 5px;
  font-weight: bold;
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
  <div class="dropdown">
    <button class="dropbtn"><?php echo htmlspecialchars($username); ?> ▾</button>
    <div class="dropdown-content">
      <a href="homepage.php">Homepage</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>
</div>

<!-- 🧭 Main Layout -->
<div class="main-container">
    <div class="sidebar">
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="manage_listings.php">Manage Listings</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="trashbin.php">Trash Bin</a>
    </div>

<div class="content">
  <?php if (isset($_GET['return']) && $_GET['return'] === 'success'): ?>
      <div style="background-color:#2ecc71; color:#fff; padding:10px; border-radius:6px; margin-bottom:10px;">
          ✅ Item marked as returned successfully.
      </div>
  <?php elseif (isset($_GET['return']) && $_GET['return'] === 'error'): ?>
      <div style="background-color:#e74c3c; color:#fff; padding:10px; border-radius:6px; margin-bottom:10px;">
          ⚠️ Failed to mark item as returned.
      </div>
  <?php endif; ?>

  <!-- Header row with title + returns button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h2>Matched Lost & Found Items</h2>
    <a href="returns.php" 
       class="returns-btn">
       📋 View Returned Records
    </a>
  </div>

  <style>
    .returns-btn {
      background-color: #f1c40f; /* bright yellow */
      color: #000;
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }
    .returns-btn:hover {
      background-color: #000;
      color: #f1c40f;
      transform: scale(1.05);
    }
  </style>


    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Item Name</th>
          <th>Contact (Owner / Finder)</th>
          <th>Email (Owner / Finder)</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['match_id']); ?></td>
            <td>
              <strong>Lost:</strong> <?php echo htmlspecialchars($row['lost_item_name']); ?><br>
              <strong>Found:</strong> <?php echo htmlspecialchars($row['found_item_name']); ?>
            </td>
            <td>
              <strong>Lost:</strong> <?php echo htmlspecialchars($row['lost_contact']); ?><br>
              <strong>Found:</strong> <?php echo htmlspecialchars($row['found_contact']); ?>
            </td>
            <td>
              <strong>Lost:</strong> <?php echo htmlspecialchars($row['lost_email']); ?><br>
              <strong>Found:</strong> <?php echo htmlspecialchars($row['found_email']); ?>
            </td>
            <td>
              <?php if ($row['status'] === 'Returned'): ?>
                <span class="status-returned">Returned</span>
              <?php else: ?>
                <?php echo htmlspecialchars($row['status']); ?>
              <?php endif; ?>
            </td>
            <td>
              <a href="send_email.php?match_id=<?php echo $row['match_id']; ?>" class="action-btn email-btn">📧 Send Email</a>
              <a href="mark_returned.php?id=<?php echo $row['match_id']; ?>" class="action-btn return-btn" onclick="return confirm('Mark this item as returned?')">✅ Returned</a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" style="text-align:center;">No matched items yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
