<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "pool_table_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle update submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['table_id'], $_POST['new_status'])) {
    $table_id = intval($_POST['table_id']);
    $new_status = $_POST['new_status'];

    if (in_array($new_status, ['available', 'booked'])) {
        $stmt = $conn->prepare("UPDATE pool_tables SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $table_id);
        if ($stmt->execute()) {
            $message = "✅ Status updated successfully.";
        } else {
            $message = "❌ Error updating status.";
        }
        $stmt->close();
    }
}

// Fetch all tables
$tables = $conn->query("SELECT id, name, status FROM pool_tables ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Table Status</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #001a33 0%, #000c1a 100%);
            padding: 30px;
            color: white;
        }

        h2 {
            color: #00c0ff;
            margin-bottom: 20px;
            text-align: center;
        }

        table {
            width: 100%;
            background: #001a33;
            border-collapse: collapse;
            box-shadow: 0 0 15px rgba(0, 192, 255, 0.3);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #003366;
            text-align: center;
        }

        th {
            background-color: #00c0ff;
            color: #001a33;
            font-weight: 600;
        }

        tr:hover {
            background-color: #003366;
        }

        select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #00c0ff;
            background-color: #001a33;
            color: #00c0ff;
            font-weight: 600;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        /* Color select text green when available is selected */
        select.available {
            color: #28a745;
        }

        button {
            background-color: #dc3545;
            color: white;
            padding: 7px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #a71d2a;
            transform: scale(1.05);
        }

        .message {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
            color: #28a745;
        }

        /* Responsive */
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            table, thead, tbody, th, td, tr {
                display: block;
                width: 100%;
            }

            thead tr {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                background: #001a33;
                border-radius: 8px;
                padding: 10px;
            }

            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border: none;
                border-bottom: 1px solid #003366;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                padding-left: 10px;
                font-weight: 700;
                text-align: left;
                color: #00c0ff;
            }

            td:last-child {
                border-bottom: 0;
            }
        }
    </style>
</head>
<body>

<h2>Update Pool Table Status</h2>

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Table ID</th>
            <th>Table Name</th>
            <th>Update Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $tables->fetch_assoc()): ?>
            <tr>
                <td data-label="Table ID"><?= $row['id'] ?></td>
                <td data-label="Table Name"><?= htmlspecialchars($row['name']) ?></td>
                <td data-label="Update Status">
                    <form method="POST" style="display: inline-flex; gap: 8px; align-items: center;">
                        <input type="hidden" name="table_id" value="<?= $row['id'] ?>">
                        <select name="new_status" class="<?= $row['status'] == 'available' ? 'available' : '' ?>">
                            <option value="available" <?= $row['status'] == 'available' ? 'selected' : '' ?>>Available</option>
                            <option value="booked" <?= $row['status'] == 'booked' ? 'selected' : '' ?>>Booked</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
