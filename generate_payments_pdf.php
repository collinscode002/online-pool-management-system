<?php
require_once 'dompdf/autoload.inc.php';
require 'db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Only allow admins
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all payments
$sql = "SELECT b.id, b.booking_time, b.duration_hours, b.total_cost, b.payment_status,
               p.name AS player_name, t.name AS table_name
        FROM bookings b
        JOIN players p ON b.player_id = p.id
        JOIN pool_tables t ON b.table_id = t.id
        ORDER BY b.booking_time DESC";

$result = $conn->query($sql);

// Start building HTML
$html = '<h2 style="text-align:center; color:#003366;">All Player Payments Report</h2>';
$html .= '<table width="100%" border="1" cellspacing="0" cellpadding="5">
            <thead style="background-color:#003366; color:#fff;">
                <tr>
                    <th>#</th>
                    <th>Player Name</th>
                    <th>Table Name</th>
                    <th>Booking Time</th>
                    <th>Duration (hrs)</th>
                    <th>Total Cost (Ksh)</th>
                    <th>Payment Status</th>
                </tr>
            </thead>
            <tbody>';

$count = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>
                    <td>' . $count++ . '</td>
                    <td>' . htmlspecialchars($row['player_name']) . '</td>
                    <td>' . htmlspecialchars($row['table_name']) . '</td>
                    <td>' . date("d M Y, H:i", strtotime($row['booking_time'])) . '</td>
                    <td>' . $row['duration_hours'] . '</td>
                    <td>' . number_format($row['total_cost'], 2) . '</td>
                    <td>' . ucfirst($row['payment_status']) . '</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="7" align="center">No payment records found.</td></tr>';
}
$html .= '</tbody></table>';

// Setup Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Download the file
$dompdf->stream("all_payments_report.pdf", ["Attachment" => true]);
exit;
