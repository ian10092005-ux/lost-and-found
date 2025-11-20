<?php
session_start();

// Only admin can perform this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get user ID from URL
if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    
    // Permanently delete the user
    $query = "DELETE FROM register WHERE rid=$user_id";
    if (mysqli_query($conn, $query)) {
        // Redirect back to trashbin
        header("Location: trashbin.php?msg=deleted");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: trashbin.php");
    exit();
}
?>
