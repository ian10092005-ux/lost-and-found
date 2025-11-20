<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['reset_user_id'])) {
    header("Location: forgot_password.php");
    exit();
}

$user_id = $_SESSION['reset_user_id'];

if (isset($_POST['reset_password'])) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    $query = "UPDATE register SET rpassword='$new_password' WHERE rid='$user_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        unset($_SESSION['reset_user_id']);
        unset($_SESSION['reset_question']);
        echo "<script>alert('✅ Password reset successfully! You can now log in.'); window.location='login.php';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="security_setup.css">
</head>
<body>
  <div class="card">
    <h2>Reset Password</h2>
    <form method="POST">
        <label for="new_password">Enter New Password:</label>
        <input type="password" name="new_password" required>
        <button type="submit" name="reset_password">Reset</button>
    </form>
  </div>
</body>
</html>
