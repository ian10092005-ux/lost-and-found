<?php 
session_start(); 
include 'config.php'; 

if (!isset($_SESSION['username'])) { 
    header("Location: login.php"); 
    exit; 
} 

$username = $_SESSION['username']; 
$role = $_SESSION['role'] ?? 'user'; 

$query = "SELECT * FROM lost_items WHERE status NOT IN ('Returned')";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Lost Items | TIP Lost & Found</title>
<link rel="stylesheet" href="homepage.css">
<style>
body {
  background-color: #fff;
  color: #000;
  font-family: "Poppins", Arial, sans-serif;
}

/* Search Bar */
.search-input {
  padding: 10px 14px;
  width: 220px;
  border-radius: 8px;
  border: 2px solid #000;
  background: #fff;
  font-size: 15px;
  transition: all 0.3s ease;
}

.search-input:focus {
  outline: none;
  transform: scale(1.03);
  box-shadow: 0 0 8px rgba(0,0,0,0.2);
}

/* Notification Popup */
.notification {
  position: fixed;
  top: 80px;
  right: 25px;
  background-color: #000;
  color: #FFD600;
  padding: 14px 20px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  opacity: 0;
  transform: translateY(-20px);
  transition: all 0.5s ease;
  z-index: 3000;
  font-weight: bold;
}
.notification.show {
  opacity: 1;
  transform: translateY(0);
}

/* Main Container */
.container {
  width: 90%;
  margin: 100px auto;
  background-color: #FFD600;
  padding: 25px 35px;
  border-radius: 16px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.25);
  border: 2px solid #000;
}

.header-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.header-section h2 {
  margin: 0;
  font-size: 24px;
  font-weight: bold;
}

.report-btn {
  background-color: #000;
  color: #FFD600;
  border: 2px solid #000;
  padding: 10px 22px;
  font-weight: bold;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
}
.report-btn:hover {
  transform: scale(1.07);
}

/* Table */
table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  border: 2px solid #000;
}

th, td {
  padding: 14px 16px;
  text-align: left;
  font-size: 15px;
  border-bottom: 1px solid #ddd;
}

th {
  background-color: #000;
  color: #FFD600;
  text-transform: uppercase;
  font-weight: bold;
}

tr:last-child td { border-bottom: none; }
tr:nth-child(even) { background-color: #f9f9f9; }

/* Item Image */
.item-img {
  width: 75px;
  height: 75px;
  object-fit: cover;
  border-radius: 8px;
  border: 2px solid #000;
  cursor: pointer;
  transition: transform 0.25s ease;
}
.item-img:hover {
  transform: scale(1.1);
}

/* Action Button */
.action-btn {
  background-color: #000;
  color: #FFD600;
  border: 2px solid #000;
  padding: 8px 14px;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
}
.action-btn:hover {
  transform: scale(1.08);
}

/* Image Modal */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  padding-top: 60px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.8);
}
.modal-content {
  margin: auto;
  display: block;
  max-width: 90%;
  max-height: 90%;
  border-radius: 12px;
}
.close {
  position: absolute;
  top: 20px;
  right: 35px;
  color: #fff;
  font-size: 40px;
  cursor: pointer;
}

/* Found Item Form Modal */
#foundFormModal {
  display: none;
  position: fixed;
  z-index: 2000;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
}

.form-box {
  background: #FFD600;
  width: 450px;
  border-radius: 12px;
  padding: 25px;
  border: 2px solid #000;
}

</style>
</head>
<body>

<nav class="navbar">
  <div class="logo-section">
    <img src="TIP logo.png" alt="TIP Logo">
    <span>Lost and Found</span>
  </div>
  <ul class="nav-links">
    <li><a href="homepage.php">Home</a></li>
    <li><a href="report_lost.php">Report Item</a></li>
    <li><a href="viewlist.php" class="active">View List</a></li>

    <?php if ($username): ?>
    <li>
      <div class="dropdown">
        <button class="dropbtn"><?php echo htmlspecialchars($username); ?> ▾</button>
        <div class="dropdown-content">
          <?php if ($role === 'admin'): ?>
          <a href="manage_users.php">Admin Panel</a>
          <?php endif; ?>
          <a href="logout.php">Logout</a>
        </div>
      </div>
    </li>
    <?php endif; ?>
  </ul>
</nav>

<div id="notification" class="notification"></div>

<div class="container">

  <!-- HEADER WITH SEARCH BAR -->
  <div class="header-section">
    <h2>Reported Lost Items</h2>

    <div style="display: flex; gap: 12px; align-items: center;">
      <input type="text" id="searchBar" placeholder="Search Items..." class="search-input">
      <button class="report-btn" id="openFoundForm">Report Found Item</button>
    </div>
  </div>

  <?php if ($result->num_rows > 0): ?>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Item Name</th>
        <th>Description</th>
        <th>Location Lost</th>
        <th>Date Lost</th>
        <th>Date Created</th>
        <th>Image</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']); ?></td>
        <td><?= htmlspecialchars($row['item_name']); ?></td>
        <td><?= htmlspecialchars($row['description']); ?></td>
        <td><?= htmlspecialchars($row['location_lost']); ?></td>
        <td><?= htmlspecialchars($row['date_lost']); ?></td>
        <td><?= htmlspecialchars($row['created_at']); ?></td>
        <td><img src="<?= htmlspecialchars($row['image'] ?: 'default.png'); ?>" class="item-img"></td>
        <td><?= htmlspecialchars($row['status']); ?></td>
        <td>
          <button class="action-btn foundBtn" data-lostid="<?= $row['id']; ?>">I Found This</button>
        </td>
      </tr>
      <?php endwhile; ?>

    </tbody>
  </table>

  <?php else: ?>
    <p class="no-items">No lost items have been reported yet.</p>
  <?php endif; ?>

</div>

<!-- Found Item Modal -->
<div id="foundFormModal">
  <div class="form-box">
    <h3>Report Found Item</h3>

    <form id="foundForm" action="submit_found_item.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" id="lostItemId" name="lost_item_id">
      <label>Item Name</label>
      <input type="text" name="item_name" required>
      <label>Location Found</label>
      <input type="text" name="location_found" required>
      <label>Description</label>
      <textarea name="description" rows="3" required></textarea>
      <label>Contact Number</label>
      <input type="text" name="contact" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Upload Image</label>
      <input type="file" name="image">
      <button type="submit" class="submit-btn">Submit Report</button>
      <button type="button" class="cancel-btn" id="cancelFoundForm">Cancel</button>
    </form>
  </div>
</div>

<!-- Image Modal -->
<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="zoomedImg">
</div>

<script>
// Image zoom
document.querySelectorAll('.item-img').forEach(img => {
  img.addEventListener('click', () => {
    document.getElementById('imgModal').style.display = "block";
    document.getElementById('zoomedImg').src = img.src;
  });
});
document.querySelector('.close').onclick = () =>
  document.getElementById('imgModal').style.display = "none";

// Found form open
document.getElementById('openFoundForm').onclick = () => {
  document.getElementById('lostItemId').value = "";
  document.getElementById('foundFormModal').style.display = "flex";
};

// "I Found This" buttons
document.querySelectorAll('.foundBtn').forEach(btn => {
  btn.onclick = () => {
    document.getElementById('lostItemId').value = btn.dataset.lostid;
    document.getElementById('foundFormModal').style.display = "flex";
  };
});

// Close modal
document.getElementById('cancelFoundForm').onclick = () =>
  document.getElementById('foundFormModal').style.display = "none";

// ------------------ SEARCH FILTER ------------------
document.getElementById("searchBar").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
