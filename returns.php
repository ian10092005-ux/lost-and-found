<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$query = "
    SELECT 
        r.id AS record_id,
        l.item_name AS lost_item,
        f.item_name AS found_item,
        l.email AS lost_email,
        f.email AS found_email,
        r.returned_at
    FROM returned_records r
    JOIN lost_items l ON r.lost_item_id = l.id
    JOIN found_reports f ON r.found_item_id = f.id
    ORDER BY r.returned_at DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
<meta charset='UTF-8'>
<title>Returned Records</title>
<link rel='stylesheet' href='manage_users.css'>
<style>
.back-btn {
  display: inline-block;
  background-color: #f1c40f; /* Yellow */
  color: #000;
  padding: 8px 14px;
  border-radius: 6px;
  font-weight: bold;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}
.back-btn:hover {
  background-color: #000;
  color: #f1c40f;
  transform: scale(1.05);
}
</style>
</head>
<body>
<div class='topbar'>
  <div class='logo-section'>
    <img src='TIP logo.png' alt='TIP Logo'>
    <span>Returned Records</span>
  </div>
</div>

<div class='main-container'>
  <div class='sidebar'>
    <a href='dashboard.php'>Dashboard</a>
    <a href='manage_listings.php'>Manage Listings</a>
    <a href='manage_users.php'>Manage Users</a>
    <a href='trashbin.php'>Trash Bin</a>
  </div>

  <div class='content'>
    <!-- 🔙 Back to Dashboard Button -->
    <div style="margin-bottom: 15px;">
      <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>

    <h2>Successfully Returned Items</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Lost Item</th>
          <th>Found Item</th>
          <th>Owner Email</th>
          <th>Finder Email</th>
          <th>Returned At</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['record_id']) ?></td>
            <td><?= htmlspecialchars($row['lost_item']) ?></td>
            <td><?= htmlspecialchars($row['found_item']) ?></td>
            <td><?= htmlspecialchars($row['lost_email']) ?></td>
            <td><?= htmlspecialchars($row['found_email']) ?></td>
            <td><?= htmlspecialchars($row['returned_at']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" style="text-align:center;">No returned items yet.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
