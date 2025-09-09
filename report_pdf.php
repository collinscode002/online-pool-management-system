<?php
require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

// Start output buffering
ob_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "pool_table_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data
$sql = "SELECT 
            players.id, 
            players.name, 
            players.contact, 
            COUNT(payments.id) AS payment_count,
            SUM(payments.amount) AS total_paid
        FROM players
        LEFT JOIN payments ON players.id = payments.player_id
        GROUP BY players.id
        ORDER BY players.name ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #990000;
            color: white;
        }
        th, td {
            padding: 8px;
            border: 1px solid #000;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Player Payment Report</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Contact</th>
            <th># Payments</th>
            <th>Total Paid</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['contact']) ?></td>
            <td><?= $row['payment_count'] ?></td>
            <td>$<?= number_format($row['total_paid'], 2) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php
$html = ob_get_clean();

// Initialize Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// Set paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render PDF
$dompdf->render();

// Output to browser (download)
$dompdf->stream("player_payment_report.pdf", array("Attachment" => 1));
?>
