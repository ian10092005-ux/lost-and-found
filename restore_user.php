<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "UPDATE register SET status='active' WHERE rid=$id";
    mysqli_query($conn, $query);
}

header("Location: trashbin.php");
exit();
?>
