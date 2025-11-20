<?php
include 'config.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$type = $_GET['type'];
$id = intval($_GET['id']);

if ($type === 'lost') {
    mysqli_query($conn, "DELETE FROM lost_items WHERE id=$id");
} elseif ($type === 'found') {
    mysqli_query($conn, "DELETE FROM found_reports WHERE id=$id");
}

header("Location: manage_listings.php");
exit;
?>
