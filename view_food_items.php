<?php
include 'conn.php'; // Include database connection

// Handle search functionality
$category = "";
if (isset($_GET["category"])) {
    $category = $_GET["category"];
}

// Prepare SQL query to fetch menu items based on category
$sql = "SELECT * FROM add_foods";
if ($category) {
    $sql .= " WHERE category = ?";
}
$stmt = $conn->prepare($sql);
if ($category) {
    $stmt->bind_param("s", $category);
}
$stmt->execute();
$menu_items = $stmt->get_result();
$stmt->close();

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Food Items</title>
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
        <h2>Food Items</h2>

        <?php if ($menu_items->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $menu_items->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["description"]); ?></td>
                            <td><?php echo number_format($row["price"], 2); ?></td>
                            <td><?php echo htmlspecialchars($row["category"]); ?></td>
                            <td>
                                <?php if (!empty($row["image"]) && file_exists($row["image"])): ?>
                                    <img src="<?php echo htmlspecialchars($row["image"]); ?>" alt="<?php echo htmlspecialchars($row["name"]); ?>">
                                <?php else: ?>
                                    <img src="path/to/default-image.jpg" alt="No Image">
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Delete button with confirmation dialog -->
                                <a href="?delete=<?php echo htmlspecialchars($row["id"]); ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No food items found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
