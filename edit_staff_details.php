<?php
include 'conn.php'; // Include database connection

// Handle delete functionality
if (isset($_GET["delete"]) && !empty(trim($_GET["delete"]))) {
    $id = trim($_GET["delete"]);

    // Validate ID as an integer
    if (filter_var($id, FILTER_VALIDATE_INT)) {
        // Prepare a delete statement
        $sql = "DELETE FROM staff WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            // Bind the ID parameter
            $stmt->bind_param("i", $id);

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Redirect to the same page to reflect changes
                header("Location: staff.php");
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
    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $date_of_birth = trim($_POST["date_of_birth"]);
    $position = trim($_POST["position"]);
    $department = trim($_POST["department"]);
    $salary = trim($_POST["salary"]);
    $address = trim($_POST["address"]);

    // Validate inputs
    if (filter_var($id, FILTER_VALIDATE_INT) && !empty($first_name) && !empty($last_name) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Prepare an update statement
        $sql = "UPDATE staff SET first_name = ?, last_name = ?, email = ?, phone = ?, date_of_birth = ?, position = ?, department = ?, salary = ?, address = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            // Bind the parameters
            $stmt->bind_param("sssssssdsi", $first_name, $last_name, $email, $phone, $date_of_birth, $position, $department, $salary, $address, $id);

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Redirect to the same page to reflect changes
                header("Location: staff.php");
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

// Prepare SQL query to fetch staff members
$sql = "SELECT * FROM staff";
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
    <title>Staff Management</title>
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
        <h2>Staff Management</h2>

        <!-- Edit Form -->
        <?php if (isset($_GET["edit"]) && !empty(trim($_GET["edit"]))) {
            $edit_id = trim($_GET["edit"]);
            $sql = "SELECT * FROM staff WHERE id = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("i", $edit_id);
                $stmt->execute();
                $staff = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                
                // Check if the staff member was found
                if (!$staff) {
                    echo "Error: Staff member not found.";
                    exit;
                }
            } else {
                echo "Error: Could not prepare the query.";
                exit;
            }
        ?>
            <h3>Edit Staff Member</h3>
            <form action="staff.php" method="post">
                <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($edit_id); ?>">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($staff["first_name"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($staff["last_name"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($staff["email"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($staff["phone"]); ?>">
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" value="<?php echo htmlspecialchars($staff["date_of_birth"]); ?>">
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="text" name="position" value="<?php echo htmlspecialchars($staff["position"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department" value="<?php echo htmlspecialchars($staff["department"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Salary</label>
                    <input type="number" step="0.01" name="salary" value="<?php echo htmlspecialchars($staff["salary"]); ?>" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="4" required><?php echo htmlspecialchars($staff["address"]); ?></textarea>
                </div>
                <div class="form-group">
                    <input type="submit" value="Update">
                </div>
            </form>
        <?php } ?>

        <!-- Staff List -->
        <h3>Staff Members</h3>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Salary</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["staff_id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["first_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["last_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["email"]); ?></td>
                            <td><?php echo htmlspecialchars($row["phone_number"]); ?></td>
                            <td><?php echo htmlspecialchars($row["position"]); ?></td>
                            <td><?php echo htmlspecialchars($row["department"]); ?></td>
                            <td><?php echo number_format($row["salary"]); ?></td>
                            <td><?php echo htmlspecialchars($row["address"]); ?></td>
                            
                            <td>
                                <!-- Edit button -->
                                <a href="?edit=<?php echo htmlspecialchars($row["staff_id"]); ?>" class="btn-edit">Edit</a>
                                <!-- Delete button with confirmation dialog -->
                                <a href="?delete=<?php echo htmlspecialchars($row["staff_id"]); ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this staff member?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No staff members found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
