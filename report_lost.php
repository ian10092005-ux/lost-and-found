<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';
$user_id = $_SESSION['user_id'] ?? 0;

$success = false; // ✅ track successful submission

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $location_lost = $_POST['location_lost'];
    $date_lost = $_POST['date_lost'];

    // Handle image upload
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $target_file = $target_dir . basename($_FILES["image"]["name"]);

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }

    // Insert data into database
    $stmt = $conn->prepare("INSERT INTO lost_items (user_id, item_name, description, contact, email, location_lost, date_lost, image, status)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("isssssss", $user_id, $item_name, $description, $contact, $email, $location_lost, $date_lost, $image_path);
    $stmt->execute();

    $success = true; // ✅ flag success
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Report Lost Item | TIP Lost & Found</title>
<link rel="stylesheet" href="homepage.css">
<style>
body { background: #fff; color: #000; }
.form-section {
    display: flex; justify-content: center; align-items: center;
    margin-top: 30px; flex-direction: column;
}
.form-container {
    background: #FFD600; color: #000; padding: 40px;
    border-radius: 12px; width: 450px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.2); text-align: left;
}
.form-container h2 { text-align: center; margin-bottom: 25px; }
label { font-weight: bold; display: block; margin-bottom: 6px; }
input[type="text"], input[type="date"], input[type="email"], textarea, input[type="file"] {
    width: 100%; padding: 10px; margin-bottom: 16px;
    border-radius: 6px; border: 2px solid #000;
    background: #fff; font-size: 14px;
}
input:focus, textarea:focus { border-color: #000; outline: none; }
button {
    width: 100%; padding: 12px; border: none; border-radius: 6px;
    background: #000; color: #FFD600; font-weight: bold;
    font-size: 15px; cursor: pointer; transition: transform 0.3s ease;
}
button:hover { transform: scale(1.05); background: #000; color: #FFD600; }

/* ✅ Success Console */
#successModal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
    justify-content: center;
    align-items: center;
    z-index: 2000;
}
.success-box {
    background: #FFD600;
    color: #000;
    text-align: center;
    padding: 25px 35px;
    border-radius: 12px;
    border: 2px solid #000;
    box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    animation: fadeIn 0.3s ease;
}
.success-box h3 {
    margin: 0;
    color: #000;
    font-size: 20px;
}
.success-icon {
    font-size: 45px;
    color: #28a745;
    margin-bottom: 10px;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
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
        <li><a href="report_lost.php" class="active">Report Item</a></li>
        <li><a href="viewlist.php">View List</a></li>
        <?php if ($username): ?>
        <li>
            <div class="dropdown">
                <button class="dropbtn"><?php echo htmlspecialchars($username); ?> ▾</button>
                <div class="dropdown-content">
                    <?php if ($role === 'admin'): ?>
                    <a href="manage_listings.php">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </li>
        <?php endif; ?>
    </ul>
</nav>

<section class="form-section">
    <div class="form-container">
        <h2>Report a Lost Item</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Item Name:</label>
            <input type="text" name="item_name" required>

            <label>Description:</label>
            <textarea name="description" rows="4" required></textarea>

            <label>Contact Number:</label>
            <input type="text" name="contact" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Location Lost:</label>
            <input type="text" name="location_lost" required>

            <label>Date Lost:</label>
            <input type="date" name="date_lost" required>

            <label>Upload Image (optional):</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" name="submit">Submit Report</button>
        </form>
    </div>
</section>

<!-- ✅ Success Console -->
<div id="successModal">
  <div class="success-box">
    <div class="success-icon">✅</div>
    <h3>Lost item successfully reported!</h3>
    <p>You’ll be redirected to the list in a moment...</p>
  </div>
</div>

<script>
// ✅ Show success console after report
<?php if ($success): ?>
    const modal = document.getElementById("successModal");
    modal.style.display = "flex";
    setTimeout(() => {
        window.location.href = "viewlist.php";
    }, 2500);
<?php endif; ?>
</script>

</body>
</html>
