<?php
session_start();
include 'config.php';

// Only admins allowed
if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_listings.php");
    exit;
}

$lost_id = intval($_POST['lost_id'] ?? 0);
$found_id = intval($_POST['found_id'] ?? 0);

if ($lost_id <= 0 || $found_id <= 0) {
    header("Location: manage_listings.php?match=error");
    exit;
}

// Use transaction for safety
$conn->begin_transaction();

try {
    // 1) Update lost_items status -> 'Found'
    $updateLost = $conn->prepare("UPDATE lost_items SET status = 'Found' WHERE id = ?");
    if (!$updateLost) throw new Exception("Prepare failed (updateLost): " . $conn->error);
    $updateLost->bind_param("i", $lost_id);
    if (!$updateLost->execute()) throw new Exception("Execute failed (updateLost): " . $updateLost->error);
    $updateLost->close();

    // 2) Update found_reports: set status 'Verified' and link lost_item_id
    // Ensure found_reports has column lost_item_id
    $updateFound = $conn->prepare("UPDATE found_reports SET status = 'Verified', lost_item_id = ? WHERE id = ?");
    if (!$updateFound) throw new Exception("Prepare failed (updateFound): " . $conn->error);
    $updateFound->bind_param("ii", $lost_id, $found_id);
    if (!$updateFound->execute()) throw new Exception("Execute failed (updateFound): " . $updateFound->error);
    $updateFound->close();

    // 3) Ensure matched_items table exists with expected columns
    $createSQL = "
        CREATE TABLE IF NOT EXISTS matched_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            lost_item_id INT NOT NULL,
            found_item_id INT NOT NULL,
            status VARCHAR(50) DEFAULT 'Pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_matched_lost FOREIGN KEY (lost_item_id) REFERENCES lost_items(id) ON DELETE CASCADE,
            CONSTRAINT fk_matched_found FOREIGN KEY (found_item_id) REFERENCES found_reports(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;
    ";
    if ($conn->query($createSQL) === false) {
        throw new Exception("Creating matched_items failed: " . $conn->error);
    }

    // 4) Insert new match record
    $insertStmt = $conn->prepare("INSERT INTO matched_items (lost_item_id, found_item_id, status) VALUES (?, ?, 'Pending')");
    if (!$insertStmt) throw new Exception("Prepare failed (insertStmt): " . $conn->error);
    $insertStmt->bind_param("ii", $lost_id, $found_id);
    if (!$insertStmt->execute()) throw new Exception("Execute failed (insertStmt): " . $insertStmt->error);
    $insertStmt->close();

    // 5) Commit
    $conn->commit();

    header("Location: manage_listings.php?match=success");
    exit;

} catch (Exception $e) {
    // rollback and show minimal error
    $conn->rollback();
    // Log error server-side if you want:
    // error_log("Match error: " . $e->getMessage());
    // Redirect with an error or show message (kept simple)
    header("Location: manage_listings.php?match=error");
    exit;
}
