<?php
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle security question setup
if (isset($_POST['save_security'])) {
    $question = $_POST['security_question'];
    $answer = strtolower(trim($_POST['security_answer'])); // normalize input
    $user_id = $_SESSION['user_id'];

    $query = "UPDATE register SET security_question='$question', security_answer='$answer' WHERE rid='$user_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // ✅ After saving, go to homepage
        header("Location: homepage.php");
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
  <title>Security Setup</title>
  <link rel="stylesheet" href="security_setup.css">
</head>
<body>
  <div class="card">
    <h2>Setup Security Question</h2>
    <form method="POST">
        <label for="security_question">Choose a Security Question:</label>
        <div class="select-wrapper">
          <select name="security_question" id="security_question" required>
            <option value="What was your first favorite book or movie?">What was your first favorite book or movie?</option>
            <option value="What is your nickname?">What is your nickname?</option>
            <option value="What was the name of your first pet?">What was the name of your first pet?</option>
            <option value="What is your favorite food?">What is your favorite food?</option>
          </select>
        </div>


        <label for="security_answer">Your Answer:</label>
        <input type="text" name="security_answer" id="security_answer" required>

        <button type="submit" name="save_security">Save</button>
    </form>
  </div>
</body>
</html>
