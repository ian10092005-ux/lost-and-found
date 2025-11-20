<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Store session variables for convenience
$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lost and Found - Homepage</title>
  <link rel="stylesheet" href="homepage.css">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="logo-section">
      <img src="TIP logo.png" alt="TIP Logo">
      <span>Lost and Found</span>
    </div>

    <ul class="nav-links">
      <li><a href="homepage.php" class="active">Home</a></li>
      <li><a href="report_lost.php">Report Item</a></li>
      <li><a href="viewlist.php">View List</a></li>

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
    </ul>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero">
    <img src="TIP logo.png" alt="TIP Logo" class="center-logo">
    <h2>Technological Institute of the Philippines</h2>
    <h3>Lost and Found</h3>
    <div class="hero-buttons">
      <button class="primary-btn" onclick="location.href='report_lost.php'">Report Item</button>
      <button class="primary-btn" onclick="location.href='viewlist.php'">View Lost Items</button>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="features">
    <div class="feature-card">
      <h3>Report & Track</h3>
      <p>Report and track lost or found items within your school community.</p>
    </div>
    <div class="feature-card">
      <h3>Return It</h3>
      <p>Help return misplaced belongings to their rightful owners.</p>
    </div>
    <div class="feature-card">
      <h3>Reunite</h3>
      <p>A simple, secure, and organized way to reunite people with their lost items.</p>
    </div>
  </section>

</body>
</html>
