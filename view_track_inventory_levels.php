<?php
include 'conn.php'; // Include database connection

// Fetch all inventory items
$sql = "SELECT * FROM inventory";
$stmt = $conn->prepare($sql);
$stmt->execute();
$inventory_items = $stmt->get_result();
$stmt->close();

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Inventory</title>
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
        <h2>Inventory</h2>

        <?php if ($inventory_items->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Supplier</th>
                        <th>Date Added</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $inventory_items->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["item_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["quantity"]); ?></td>
                            <td><?php echo number_format($row["unit_price"], 2); ?></td>
                            <td><?php echo htmlspecialchars($row["supplier"]); ?></td>
                            <td><?php echo htmlspecialchars($row["date_added"]); ?></td>
                            <td><?php echo htmlspecialchars($row["last_updated"]); ?></td>
                            <td>
                                <a href="edit_inventory.php?id=<?php echo htmlspecialchars($row["id"]); ?>" class="btn btn-edit">Edit</a>
                                <a href="delete_inventory.php?id=<?php echo htmlspecialchars($row["id"]); ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No inventory items found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
