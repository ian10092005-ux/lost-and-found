<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// get reporter id
$user_query = $conn->prepare("SELECT rid FROM register WHERE rusername=?");
$user_query->bind_param("s", $username);
$user_query->execute();
$user_result = $user_query->get_result();
$user_row = $user_result->fetch_assoc();
$reporter_id = $user_row['rid'] ?? null;

// get POST data
$lost_item_id = !empty($_POST['lost_item_id']) ? $_POST['lost_item_id'] : null;
$item_name = $_POST['item_name'] ?? '';
$location_found = $_POST['location_found'] ?? '';
$description = $_POST['description'] ?? '';
$contact = $_POST['contact'] ?? '';
$email = $_POST['email'] ?? '';

// handle image upload
$image_path = null;
if (!empty($_FILES['image']['name'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $unique_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $unique_name;
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_path = $target_file;
    }
}

// insert found report
$stmt = $conn->prepare("
    INSERT INTO found_reports 
    (lost_item_id, reporter_id, item_name, description, contact, email, image, status, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, 'Unverified', NOW())
");
$stmt->bind_param("iisssss", $lost_item_id, $reporter_id, $item_name, $description, $contact, $email, $image_path);
$stmt->execute();

// redirect back with success flag
header("Location: viewlist.php?submitted=1");
exit;
?>
