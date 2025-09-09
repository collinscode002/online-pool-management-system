<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$sql = "SELECT * FROM pool_tables ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Tables - Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            color: #00c0ff;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('poolbackground.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
        }

        .content-wrapper {
            position: relative;
            z-index: 2;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #00c0ff;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: auto;
            max-width: 1000px;
            background-color: #001a33;
            color: #00c0ff;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
            border-radius: 12px;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #00334d;
        }

        th {
            background-color: #00c0ff;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #002244;
        }

        tr:hover {
            background-color: #003355;
        }

        .status-available {
            color: #28a745;
            font-weight: bold;
        }

        .status-booked {
            color: #ff4d4d;
            font-weight: bold;
        }

        .back-btn {
            display: block;
            width: fit-content;
            margin: 30px auto 0 auto;
            padding: 10px 20px;
            background-color: #00c0ff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .back-btn:hover {
            background-color: #0091b6;
        }

        .delete-btn {
            background-color: #ff4d4d;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .delete-btn:hover {
            background-color: #cc0000;
        }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            td {
                padding: 12px;
                position: relative;
                padding-left: 50%;
                text-align: left;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 20px;
                top: 12px;
                font-weight: bold;
                color: #00c0ff;
            }
        }
    </style>
</head>
<body>

<div class="content-wrapper">
    <h2>View Pool Tables</h2>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Table Number</th>
            <th>Table Name</th>
            <th>Status</th>
            <th>Rate/Hour</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="ID"><?= $row['id'] ?></td>
                    <td data-label="Table Number"><?= htmlspecialchars($row['table_number']) ?></td>
                    <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
                    <td data-label="Status" class="status-<?= $row['status'] ?>">
                        <?= ucfirst($row['status']) ?>
                    </td>
                    <td data-label="Rate">Ksh<?= number_format($row['rate_per_hour'], 2) ?></td>
                    <td data-label="Created"><?= $row['created_at'] ?? 'N/A' ?></td>
                    <td data-label="Action">
                        <form method="post" action="delete_table.php" onsubmit="return confirm('Are you sure you want to delete this table?');">
                            <input type="hidden" name="table_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No tables found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>
