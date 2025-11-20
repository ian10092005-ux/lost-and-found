<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get the user ID to move to trashbin
if (isset($_GET['id'])) {
    $user_id_to_trash = intval($_GET['id']);

    // Soft delete: set status to 'deleted'
    $query = "UPDATE register SET status='deleted' WHERE rid='$user_id_to_trash'";
    if (mysqli_query($conn, $query)) {

        // Check if the user is deleting their own account
        if ($user_id_to_trash == $_SESSION['user_id']) {
            // Show alert and logout
            echo "<script>
                alert('⚠️ Your account has been moved to Trashbin. You will be logged out.');
                window.location.href = 'logout.php';
            </script>";
            exit();
        } else {
            // Redirect back to manage_users with a success message
            header("Location: manage_users.php?msg=User moved to Trashbin");
            exit();
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: manage_users.php");
    exit();
}
?>
