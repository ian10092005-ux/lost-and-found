<?php
session_start();
include 'config.php';

// Admin only
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $match_id = intval($_GET['id']);

    // ✅ Get matched record details
    $query = $conn->prepare("
        SELECT 
            m.id AS match_id,
            m.lost_item_id,
            m.found_item_id,
            l.item_name AS lost_item_name,
            f.item_name AS found_item_name
        FROM matched_items m
        JOIN lost_items l ON m.lost_item_id = l.id
        JOIN found_reports f ON m.found_item_id = f.id
        WHERE m.id = ?
    ");
    $query->bind_param("i", $match_id);
    $query->execute();
    $result = $query->get_result();
    $match = $result->fetch_assoc();

    if ($match) {
        // ✅ Step 1: Create table if it doesn't exist
        $createTable = "
            CREATE TABLE IF NOT EXISTS returned_records (
                id INT AUTO_INCREMENT PRIMARY KEY,
                lost_item_id INT NOT NULL,
                found_item_id INT NOT NULL,
                returned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (lost_item_id) REFERENCES lost_items(id) ON DELETE CASCADE,
                FOREIGN KEY (found_item_id) REFERENCES found_reports(id) ON DELETE CASCADE
            ) ENGINE=InnoDB;
        ";
        $conn->query($createTable);

        // ✅ Step 2: Insert record into returned_records
        $insert = $conn->prepare("
            INSERT INTO returned_records (lost_item_id, found_item_id)
            VALUES (?, ?)
        ");
        $insert->bind_param("ii", $match['lost_item_id'], $match['found_item_id']);
        $insert->execute();

        // ✅ Step 3: Update statuses
        $conn->query("UPDATE lost_items SET status = 'Returned' WHERE id = {$match['lost_item_id']}");
        $conn->query("UPDATE found_reports SET status = 'Returned' WHERE id = {$match['found_item_id']}");

        // ✅ Step 4: Remove from matched_items (so it's not in dashboard anymore)
        $delete = $conn->prepare("DELETE FROM matched_items WHERE id = ?");
        $delete->bind_param("i", $match_id);
        $delete->execute();

        // ✅ Step 5: Redirect with success
        header("Location: dashboard.php?return=success");
        exit;
    }
}

// ❌ If failed
header("Location: dashboard.php?return=error");
exit;
?>
