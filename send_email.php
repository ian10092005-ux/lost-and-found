<?php
session_start();
require 'config.php';
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// --- Check admin access ---
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// --- Get match info ---
if (!isset($_GET['match_id'])) {
    die("Invalid match ID");
}

$match_id = (int)$_GET['match_id'];

// --- Fetch matched item data ---
$query = "
    SELECT 
        m.id AS match_id,
        l.item_name AS lost_item_name,
        l.email AS lost_email,
        l.contact AS lost_contact,
        f.item_name AS found_item_name,
        f.email AS found_email,
        f.contact AS found_contact,
        m.created_at
    FROM matched_items m
    JOIN lost_items l ON m.lost_item_id = l.id
    JOIN found_reports f ON m.found_item_id = f.id
    WHERE m.id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $match_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Match not found.");
}

$match = $result->fetch_assoc();

// --- Generate PDF receipt using Dompdf ---
$dompdf = new Dompdf();

$html = '
<html>
<head><style>
body { font-family: DejaVu Sans, sans-serif; }
h2 { text-align:center; }
table { width:100%; border-collapse: collapse; margin-top:20px; }
td, th { border:1px solid #000; padding:8px; text-align:left; }
</style></head>
<body>
    <h2>TIP Lost & Found - Match Confirmation</h2>
    <p>Below are the details of the matched lost and found items:</p>
    <table>
        <tr><th>Match ID</th><td>' . htmlspecialchars($match['match_id']) . '</td></tr>
        <tr><th>Lost Item</th><td>' . htmlspecialchars($match['lost_item_name']) . '</td></tr>
        <tr><th>Found Item</th><td>' . htmlspecialchars($match['found_item_name']) . '</td></tr>
        <tr><th>Owner Email</th><td>' . htmlspecialchars($match['lost_email']) . '</td></tr>
        <tr><th>Finder Email</th><td>' . htmlspecialchars($match['found_email']) . '</td></tr>
        <tr><th>Owner Contact</th><td>' . htmlspecialchars($match['lost_contact']) . '</td></tr>
        <tr><th>Finder Contact</th><td>' . htmlspecialchars($match['found_contact']) . '</td></tr>
        <tr><th>Matched On</th><td>' . htmlspecialchars($match['created_at']) . '</td></tr>
    </table>
    <p style="margin-top:30px;">Please coordinate to return the item to its rightful owner.</p>
</body>
</html>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$pdfOutput = $dompdf->output();
$pdfFile = tempnam(sys_get_temp_dir(), 'match_') . '.pdf';
file_put_contents($pdfFile, $pdfOutput);

// --- Send Email via PHPMailer ---
$mail = new PHPMailer(true);

try {
    // SMTP config
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'ian10092005@gmail.com'; // Your Gmail
    $mail->Password = 'dzpt bzho kxzy axmn'; // <-- Replace with your App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Sender info
    $mail->setFrom('ian10092005@gmail.com', 'TIP Lost & Found Admin');

    // Recipients (Owner + Finder)
    $mail->addAddress($match['lost_email'], 'Owner');
    $mail->addAddress($match['found_email'], 'Finder');

    // Attachment
    $mail->addAttachment($pdfFile, 'Match_Confirmation.pdf');

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'TIP Lost & Found - Matched Item Confirmation';
    $mail->Body = '
        <p>Hello,</p>
        <p>This is to inform you that a lost item and found report have been successfully matched:</p>
        <ul>
            <li><strong>Lost Item:</strong> ' . htmlspecialchars($match['lost_item_name']) . '</li>
            <li><strong>Found Item:</strong> ' . htmlspecialchars($match['found_item_name']) . '</li>
        </ul>
        <p>Attached is a confirmation PDF for your records. Please coordinate via the contact information provided to return the item safely.</p>
        <p>— TIP Lost & Found Admin</p>
    ';

    $mail->send();

    unlink($pdfFile); // cleanup temp file

    echo "<script>
        alert('Email sent successfully to both owner and finder!');
        window.location.href = 'dashboard.php';
    </script>";
} catch (Exception $e) {
    echo "<script>
        alert('Email failed to send: " . addslashes($mail->ErrorInfo) . "');
        window.location.href = 'dashboard.php';
    </script>";
}
?>
