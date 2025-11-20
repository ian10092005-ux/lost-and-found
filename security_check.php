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
$question = $_SESSION['reset_question'];

if (isset($_POST['submit_answer'])) {
    $answer = strtolower(trim($_POST['security_answer']));
    $query = "SELECT * FROM register WHERE rid='$user_id' AND security_answer='$answer' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        header("Location: reset_password.php");
        exit();
    } else {
        echo "<script>alert('❌ Incorrect answer. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Security Check</title>
  <link rel="stylesheet" href="security_setup.css">
</head>
<body>
  <div class="card">
    <h2>Security Check</h2>
    <p><strong><?php echo $question; ?></strong></p>
    <form method="POST">
        <label for="security_answer">Your Answer:</label>
        <input type="text" name="security_answer" required>
        <button type="submit" name="submit_answer">Verify</button>
    </form>
  </div>
</body>
</html>
