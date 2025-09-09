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
$message_class = "";

$table_number = "";
$name = "";
$rate = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table_number = intval($_POST['table_number'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $rate = floatval($_POST['rate_per_hour'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($table_number <= 0) {
        $message = "❗ Please enter a valid Table Number (positive integer).";
        $message_class = "error";
    } elseif (empty($name)) {
        $message = "❗ Table Name cannot be empty.";
        $message_class = "error";
    } elseif ($rate <= 0) {
        // $message = "❗ Please enter a valid Rate per Hour (greater than 0).";
        $message_class = "error";
    } elseif (!in_array($status, ['available', 'booked'])) {
        $message = "❗ Please select a valid Status.";
        $message_class = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO pool_tables (table_number, name, rate_per_hour, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $table_number, $name, $rate, $status);

        if ($stmt->execute()) {
            $message = "✅ Table added successfully!";
            $message_class = "success";

            // Reset form values
            $table_number = "";
            $name = "";
            $rate = "";
            $status = "";
        } else {
            if ($conn->errno === 1062) {
                $message = "❌ Error: Table Number {$table_number} already exists. Please use a unique number.";
            } else {
                $message = "❌ Error adding table: " . $conn->error;
            }
            $message_class = "error";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Add Pool Table</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 30px;
        background: linear-gradient(135deg, #001a33 0%, #000c1a 100%);
        color: white;
        margin: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
    }
    h2 {
        color: #00c0ff;
        text-align: center;
        margin-bottom: 25px;
        user-select: none;
    }
    form {
        background: #001a33;
        padding: 30px 35px;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0, 192, 255, 0.4);
        max-width: 480px;
        width: 100%;
        box-sizing: border-box;
        transition: box-shadow 0.3s ease;
    }
    form:hover {
        box-shadow: 0 0 28px rgba(0, 192, 255, 0.7);
    }
    label {
        display: block;
        margin-top: 18px;
        font-weight: 600;
        color: #00c0ff;
        user-select: none;
    }
    input[type="number"],
    input[type="text"],
    select {
        width: 100%;
        padding: 12px 15px;
        margin-top: 8px;
        border: 1.5px solid #00c0ff;
        border-radius: 10px;
        font-size: 1rem;
        background-color: #000c1a;
        color: white;
        box-sizing: border-box;
        transition: border-color 0.3s ease, color 0.3s ease, background-color 0.3s ease;
    }
    input[type="number"]:focus,
    input[type="text"]:focus,
    select:focus {
        outline: none;
        border-color: #28a745;
        background-color: #001a33;
        color: #28a745;
    }
    select {
        cursor: pointer;
    }
    input[type="submit"] {
        margin-top: 28px;
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 14px 0;
        border-radius: 10px;
        cursor: pointer;
        font-size: 1.1rem;
        width: 100%;
        font-weight: 700;
        transition: background-color 0.3s ease, transform 0.2s ease;
        user-select: none;
    }
    input[type="submit"]:hover {
        background-color: #a71d2a;
        transform: scale(1.05);
    }
    .message {
        max-width: 480px;
        margin: 22px auto 0;
        padding: 15px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1rem;
        text-align: center;
        user-select: none;
    }
    .success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #28a745;
        background-color: #00330033;
        border-color: #28a745aa;
    }
    .error {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #dc3545;
        background-color: #33000033;
        border-color: #dc3545aa;
    }
    @media (max-width: 600px) {
        body {
            padding: 20px 10px;
        }
        form {
            padding: 20px 22px;
            box-shadow: 0 0 15px rgba(0, 192, 255, 0.25);
        }
        input[type="submit"] {
            font-size: 1rem;
            padding: 12px 0;
        }
    }
</style>
</head>
<body>

<h2>Add New Pool Table</h2>

<form method="POST" novalidate>
    <label for="table_number">Table Number:</label>
    <input type="number" id="table_number" name="table_number" required min="1" placeholder="Enter unique table number" value="<?= htmlspecialchars($table_number) ?>">

    <label for="name">Table Name:</label>
    <input type="text" id="name" name="name" required placeholder="Enter table name" value="<?= htmlspecialchars($name) ?>">

    <label for="rate_per_hour">Rate per Hour (ksh):</label>
    <input type="number" id="rate_per_hour" name="rate_per_hour" step="0.01" required min="0.01" placeholder="Enter rate per hour" value="<?= htmlspecialchars($rate) ?>">

    <label for="status">Status:</label>
    <select id="status" name="status" required>
        <option value="" <?= $status === "" ? "selected" : "" ?>>-- Select Status --</option>
        <option value="available" <?= $status === "available" ? "selected" : "" ?>>Available</option>
        <option value="booked" <?= $status === "booked" ? "selected" : "" ?>>Booked</option>
    </select>

    <input type="submit" value="Add Table">
</form>

<?php if (!empty($message)): ?>
    <div class="message <?= $message_class ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

</body>
</html>
