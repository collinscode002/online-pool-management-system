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

// Handle add
if (isset($_POST['add'])) {
    $table_number = $_POST['table_number'];
    if (!empty($table_number)) {
        $stmt = $conn->prepare("INSERT INTO pool_tables (table_number) VALUES (?)");
        $stmt->bind_param("s", $table_number);
        $stmt->execute();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM pool_tables WHERE id=$id");
}

// Handle edit
if (isset($_POST['edit'])) {
    $id = $_POST['table_id'];
    $new_number = $_POST['new_table_number'];
    $new_status = $_POST['new_status'];

    $stmt = $conn->prepare("UPDATE pool_tables SET table_number=?, status=? WHERE id=?");
    $stmt->bind_param("ssi", $new_number, $new_status, $id);
    $stmt->execute();
}

// Fetch tables
$tables = $conn->query("SELECT * FROM pool_tables ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Pool Tables</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0fff0;
            padding: 40px;
            text-align: center;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #888;
        }

        th, td {
            padding: 10px;
        }

        h1 {
            color: darkgreen;
        }

        form.inline-form {
            display: inline;
        }

        input[type="text"], select {
            padding: 5px;
            width: 120px;
        }

        input[type="submit"] {
            padding: 6px 12px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
            margin: 2px;
        }

        a.delete {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link {
            margin-top: 20px;
            display: block;
            text-decoration: none;
            color: #0055cc;
        }

        .add-form {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <h1>Manage Pool Tables</h1>

    <form method="post" class="add-form">
        <input type="text" name="table_number" placeholder="Enter Table Number" required>
        <input type="submit" name="add" value="Add Table">
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Table Number</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $tables->fetch_assoc()): ?>
        <tr>
            <form method="post" class="inline-form">
                <td><?= $row['id'] ?></td>
                <td>
                    <input type="text" name="new_table_number" value="<?= htmlspecialchars($row['table_number']) ?>" required>
                </td>
                <td>
                    <select name="new_status">
                        <option value="available" <?= $row['status'] == 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="occupied" <?= $row['status'] == 'occupied' ? 'selected' : '' ?>>Occupied</option>
                        <option value="maintenance" <?= $row['status'] == 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                    </select>
                </td>
                <td>
                    <input type="hidden" name="table_id" value="<?= $row['id'] ?>">
                    <input type="submit" name="edit" value="Update">
                    <a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this table?')">Delete</a>
                </td>
            </form>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
</body>
</html>
