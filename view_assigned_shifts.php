<?php
include 'conn.php'; // Include database connection

// Handle delete functionality
if (isset($_GET["delete"]) && !empty(trim($_GET["delete"]))) {
    $id = trim($_GET["delete"]);

    // Validate ID as an integer
    if (filter_var($id, FILTER_VALIDATE_INT)) {
        // Prepare a delete statement
        $sql = "DELETE FROM Shifts WHERE ShiftID = ?";
        if ($stmt = $conn->prepare($sql)) {
            // Bind the ID parameter
            $stmt->bind_param("i", $id);

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Redirect to the same page to reflect changes
                header("Location: shifts.php");
                exit;
            } else {
                echo "Error: Could not execute the query.";
            }

            // Close the statement
            $stmt->close();
        } else {
            echo "Error: Could not prepare the query.";
        }
    } else {
        echo "Error: Invalid ID.";
    }
}

// Handle edit functionality
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit_id"])) {
    $id = trim($_POST["edit_id"]);
    $shift_name = trim($_POST["shift_name"]);
    $start_time = trim($_POST["start_time"]);
    $end_time = trim($_POST["end_time"]);
    $shift_date = trim($_POST["shift_date"]);

    // Validate inputs
    if (filter_var($id, FILTER_VALIDATE_INT) && !empty($shift_name) && !empty($start_time) && !empty($end_time) && !empty($shift_date)) {
        // Prepare an update statement
        $sql = "UPDATE Shifts SET ShiftName = ?, StartTime = ?, EndTime = ?, ShiftDate = ? WHERE ShiftID = ?";
        if ($stmt = $conn->prepare($sql)) {
            // Bind the parameters
            $stmt->bind_param("ssssi", $shift_name, $start_time, $end_time, $shift_date, $id);

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Redirect to the same page to reflect changes
                header("Location: shifts.php");
                exit;
            } else {
                echo "Error: Could not execute the query.";
            }

            // Close the statement
            $stmt->close();
        } else {
            echo "Error: Could not prepare the query.";
        }
    } else {
        echo "Error: Invalid inputs.";
    }
}

// Prepare SQL query to fetch shifts
$sql = "SELECT * FROM Shifts";
$result = $conn->query($sql);

// Check if the query executed successfully
if (!$result) {
    die("Error: Could not execute the query.");
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shift Management</title>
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
        <h2>Shift Management</h2>

        <!-- Edit Form -->
        <?php if (isset($_GET["edit"]) && !empty(trim($_GET["edit"]))) {
            $edit_id = trim($_GET["edit"]);
            $sql = "SELECT * FROM Shifts WHERE ShiftID = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("i", $edit_id);
                $stmt->execute();
                $shift = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                
                // Check if the shift was found
                if (!$shift) {
                    echo "Error: Shift not found.";
                    exit;
                }
            } else {
                echo "Error: Could not prepare the query.";
                exit;
            }
        ?>
            <h3>Edit Shift</h3>
            <form action="shifts.php" method="post">
                <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($edit_id); ?>">
                <div class="form-group">
                    <label>Shift Name</label>
                    <input type="text" name="shift_name" value="<?php echo htmlspecialchars($shift["ShiftName"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Start Time</label>
                    <input type="time" name="start_time" value="<?php echo htmlspecialchars($shift["StartTime"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>End Time</label>
                    <input type="time" name="end_time" value="<?php echo htmlspecialchars($shift["EndTime"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Shift Date</label>
                    <input type="date" name="shift_date" value="<?php echo htmlspecialchars($shift["ShiftDate"]); ?>" required>
                </div>
                <div class="form-group">
                    <input type="submit" value="Update">
                </div>
            </form>
        <?php } ?>

        <!-- Shifts List -->
        <h3>Shifts</h3>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Shift ID</th>
                        <th>Shift Name</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Shift Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["ShiftID"]); ?></td>
                            <td><?php echo htmlspecialchars($row["ShiftName"]); ?></td>
                            <td><?php echo htmlspecialchars($row["StartTime"]); ?></td>
                            <td><?php echo htmlspecialchars($row["EndTime"]); ?></td>
                            <td><?php echo htmlspecialchars($row["ShiftDate"]); ?></td>
                            <td>
                                <!-- Edit button -->
                                <a href="?edit=<?php echo htmlspecialchars($row["ShiftID"]); ?>" class="btn-edit">Edit</a>
                                <!-- Delete button with confirmation dialog -->
                                <a href="?delete=<?php echo htmlspecialchars($row["ShiftID"]); ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this shift?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No shifts found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
