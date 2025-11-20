<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit_email'])) {
    $email = strtolower(trim($_POST['email']));
    $query = "SELECT * FROM register WHERE remail='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['reset_user_id'] = $row['rid'];
        $_SESSION['reset_question'] = $row['security_question'];
        header("Location: security_check.php");
        exit();
    } else {
        echo "<script>alert('⚠️ Email not found. Please use your TIP email.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="security_setup.css">
</head>
<body>
  <div class="card">
    <h2>Forgot Password</h2>
    <form method="POST">
        <label for="email">Enter your TIP Email:</label>
        <input type="email" name="email" required>
        <button type="submit" name="submit_email">Next</button>
    </form>
  </div>
</body>
</html>
