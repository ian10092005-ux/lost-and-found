<?php
session_start();
include 'config.php';

// Admin check
if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'];

// Fetch unmatched lost items (not Found)
$lost_query = mysqli_query($conn, "
    SELECT id, item_name, description, contact, email, location_lost, date_lost, image, status, created_at
    FROM lost_items
    WHERE status IS NULL OR status NOT IN ('Found', 'Returned')
    ORDER BY created_at DESC
");

// Fetch unmatched found items (not Verified and not linked)
$found_query = mysqli_query($conn, "
    SELECT id, lost_item_id, item_name, description, contact, email, image, status, created_at
    FROM found_reports
    WHERE (status NOT IN ('Verified', 'Returned') OR status IS NULL)
    ORDER BY created_at DESC
");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Listings | Admin Panel</title>
    <link rel="stylesheet" href="manage_users.css">
    <style>
        /* keep styles minimal to match your site */
        .listing-img { width:80px; height:80px; object-fit:cover; border-radius:6px; cursor:pointer; transition:transform .25s; }
        .listing-img:hover { transform: scale(1.05); }
        .match-container { position: fixed; top: 70px; right: 40px; z-index:9999; display:none; }
        .match-btn { background:#FFD700; color:#000; padding:10px 16px; border-radius:8px; border:2px solid #000; font-weight:700; cursor:pointer; }
        .delete-btn { display:inline-block; padding:8px 12px; border-radius:6px; background:#e74c3c; color:#fff; text-decoration:none; border:2px solid #c0392b; }
        input[type="radio"] { transform: scale(1.1); margin-right:6px; }
    </style>
</head>
<body>

<!-- topbar -->
<div class="topbar">
    <div class="logo-section">
        <img src="TIP logo.png" alt="TIP Logo">
        <span>TIP Lost & Found Admin</span>
    </div>
    <div class="dropdown">
        <button class="dropbtn"><?php echo htmlspecialchars($username); ?> ▾</button>
        <div class="dropdown-content">
            <a href="homepage.php">Homepage</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>

<div class="main-container">
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_listings.php" class="active">Manage Listings</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="trashbin.php">Trash Bin</a>
    </div>

    <div class="content">
        <h2>Manage Lost & Found Reports</h2>

        <!-- Match button (shows when admin selects one lost + one found) -->
        <div class="match-container" id="matchContainer">
            <form id="matchForm" action="match_items.php" method="POST">
                <input type="hidden" name="lost_id" id="lost_id">
                <input type="hidden" name="found_id" id="found_id">
                <button type="submit" class="match-btn" id="matchButton">Match Selected Items</button>
            </form>
        </div>

        <!-- Lost Items -->
        <h3>Lost Item Reports</h3>
        <table id="lostTable">
            <thead>
                <tr>
                    <th>Select</th>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Location Lost</th>
                    <th>Date Lost</th>
                    <th>Date Created</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($lost_query && mysqli_num_rows($lost_query) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($lost_query)): ?>
                        <tr>
                            <td><input type="radio" name="lost_select" value="<?php echo (int)$row['id']; ?>"></td>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['item_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['contact'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['location_lost'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['date_lost'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at'] ?? ''); ?></td>
                            <td>
                                <?php if (!empty($row['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($row['image']); ?>" class="listing-img" alt="img">
                                <?php else: ?>No Image<?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['status'] ?? ''); ?></td>
                            <td>
                                <a href="delete_item.php?type=lost&id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this lost item?')" class="delete-btn">🗑️ Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="12">No unmatched lost item reports.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Found Items -->
        <h3>Found Item Reports</h3>
        <table id="foundTable">
            <thead>
                <tr>
                    <th>Select</th>
                    <th>ID</th>
                    <th>Lost Item ID</th>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Date Created</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($found_query && mysqli_num_rows($found_query) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($found_query)): ?>
                        <tr>
                            <td><input type="radio" name="found_select" value="<?php echo (int)$row['id']; ?>"></td>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['lost_item_id'] ?? '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['item_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['contact'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at'] ?? ''); ?></td>
                            <td>
                                <?php if (!empty($row['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($row['image']); ?>" class="listing-img" alt="img">
                                <?php else: ?>No Image<?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['status'] ?? ''); ?></td>
                            <td>
                                <!-- for one-off match you can also provide an inline form that accepts lost id,
                                     but the UI here supports selecting one lost + one found and clicking match -->
                                <a href="delete_item.php?type=found&id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this found item?')" class="delete-btn">🗑️ Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10">No unmatched found item reports.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- Image Zoom Modal (same behavior as before) -->
<div id="imgModal" style="display:none;position:fixed;z-index:9999;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.8);padding-top:60px;">
  <span class="close" style="position:absolute;top:30px;right:45px;color:#fff;font-size:40px;cursor:pointer;">&times;</span>
  <img id="zoomedImg" style="margin:auto;display:block;max-width:90%;max-height:90%;border-radius:12px;">
</div>

<script>
// radio deselect logic + show match button when exactly 1 lost + 1 found selected
let lastChecked = null;
const radios = document.querySelectorAll('input[type="radio"]');

radios.forEach(radio => {
    radio.addEventListener('click', function() {
        if (this === lastChecked) {
            this.checked = false;
            lastChecked = null;
        } else {
            lastChecked = this;
        }
        updateMatchButton();
    });
});

function updateMatchButton(){
    const selectedLost = document.querySelector('input[name="lost_select"]:checked');
    const selectedFound = document.querySelector('input[name="found_select"]:checked');
    const matchContainer = document.getElementById('matchContainer');
    const lostInput = document.getElementById('lost_id');
    const foundInput = document.getElementById('found_id');

    if (selectedLost && selectedFound) {
        matchContainer.style.display = 'block';
        lostInput.value = selectedLost.value;
        foundInput.value = selectedFound.value;
    } else {
        matchContainer.style.display = 'none';
        if (lostInput) lostInput.value = '';
        if (foundInput) foundInput.value = '';
    }
}

// image modal
document.querySelectorAll('.listing-img').forEach(img => {
    img.addEventListener('click', () => {
        const modal = document.getElementById('imgModal');
        document.getElementById('zoomedImg').src = img.src;
        modal.style.display = 'block';
    });
});
document.querySelectorAll('.close').forEach(c => c.addEventListener('click', () => {
    document.getElementById('imgModal').style.display = 'none';
}));
window.addEventListener('click', e => {
    if (e.target.id === 'imgModal') document.getElementById('imgModal').style.display = 'none';
});
</script>

</body>
</html>
