<?php
include 'conn.php'; // Include database connection

// Initialize variables
$table_number = $seats = "";
$table_number_err = $seats_err = "";

// Handle form submission for adding a new table
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_table"])) {
    $table_number = trim($_POST["table_number"]);
    $seats = trim($_POST["seats"]);

    // Validate inputs
    if (empty($table_number)) {
        $table_number_err = "Please enter the table number.";
    }
    if (empty($seats) || !is_numeric($seats)) {
        $seats_err = "Please enter a valid number of seats.";
    }

    // Check for errors before inserting into database
    if (empty($table_number_err) && empty($seats_err)) {
        $sql = "INSERT INTO Tables (TableNumber, Seats, Status) VALUES (?, ?, 'Available')";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ii", $table_number, $seats);

            if ($stmt->execute()) {
                header("Location: table_management.php");
                exit;
            } else {
                echo "Error: Could not execute the query. " . $conn->error;
            }

            $stmt->close();
        } else {
            echo "Error: Could not prepare the query. " . $conn->error;
        }
    }
}

// Handle delete functionality
if (isset($_GET["delete"]) && !empty(trim($_GET["delete"]))) {
    $id = trim($_GET["delete"]);

    if (filter_var($id, FILTER_VALIDATE_INT)) {
        $sql = "DELETE FROM Tables WHERE TableID = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                header("Location: table_management.php");
                exit;
            } else {
                echo "Error: Could not execute the query. " . $conn->error;
            }

            $stmt->close();
        } else {
            echo "Error: Could not prepare the query. " . $conn->error;
        }
    } else {
        echo "Error: Invalid ID.";
    }
}

// Handle edit functionality
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit_id"])) {
    $id = trim($_POST["edit_id"]);
    $table_number = trim($_POST["table_number"]);
    $seats = trim($_POST["seats"]);
    $status = trim($_POST["status"]);

    if (filter_var($id, FILTER_VALIDATE_INT) && !empty($table_number) && !empty($seats)) {
        $sql = "UPDATE Tables SET TableNumber = ?, Seats = ?, Status = ? WHERE TableID = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("iisi", $table_number, $seats, $status, $id);

            if ($stmt->execute()) {
                header("Location: table_management.php");
                exit;
            } else {
                echo "Error: Could not execute the query. " . $conn->error;
            }

            $stmt->close();
        } else {
            echo "Error: Could not prepare the query. " . $conn->error;
        }
    } else {
        echo "Error: Invalid inputs.";
    }
}

// Fetch all tables
$sql = "SELECT * FROM Tables";
$result = $conn->query($sql);

if (!$result) {
    die("Error: Could not execute the query. " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Table Management</title>
    <style>
        body {
    font: 14px sans-serif;
}

.wrapper {
    width: 80%;
    padding: 20px;
    margin: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ddd;
    padding: 8px;
}

th {
    background-color: #f2f2f2;
}

.btn-edit {
    color: green;
    text-decoration: none;
    padding: 5px 10px;
    border: 1px solid green;
    border-radius: 4px;
    background-color: #e8f5e9;
}

.btn-edit:hover {
    text-decoration: underline;
    background-color: #c8e6c9;
}

.btn-delete {
    color: red;
    text-decoration: none;
    padding: 5px 10px;
    border: 1px solid red;
    border-radius: 4px;
    background-color: #ffebee;
}

.btn-delete:hover {
    text-decoration: underline;
    background-color: #ffcdd2;
}

.form-group {
    margin-bottom: 15px;
}

.error {
    color: red;
}

    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Table Management</h2>

        <!-- Add New Table Form -->
        <h3>Add New Table</h3>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Table Number</label>
                <input type="text" name="table_number" value="<?php echo htmlspecialchars($table_number); ?>" required>
                <span class="error"><?php echo $table_number_err; ?></span>
            </div>
            <div class="form-group">
                <label>Seats</label>
                <input type="text" name="seats" value="<?php echo htmlspecialchars($seats); ?>" required>
                <span class="error"><?php echo $seats_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" name="add_table" value="Add Table">
            </div>
        </form>

        <!-- Tables List -->
        <h3>Tables</h3>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Table ID</th>
                        <th>Table Number</th>
                        <th>Seats</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["TableID"]); ?></td>
                            <td><?php echo htmlspecialchars($row["TableNumber"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Seats"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Status"]); ?></td>
                            <td>
                                <!-- Edit button -->
                                <a href="?edit=<?php echo htmlspecialchars($row["TableID"]); ?>" class="btn-edit">Edit</a>
                                <!-- Delete button with confirmation dialog -->
                                <a href="?delete=<?php echo htmlspecialchars($row["TableID"]); ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this table?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No tables found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
