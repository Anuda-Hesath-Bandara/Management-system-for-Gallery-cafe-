<?php
include 'conn.php'; // Include database connection

// Initialize variables
$cuisine_type = "";
$menu_items = [];

// Handle search functionality
if (isset($_GET["cuisine_type"])) {
    $cuisine_type = $_GET["cuisine_type"];
}

// Prepare SQL query to fetch menu items based on cuisine type
$sql = "SELECT * FROM add_beverages";
if ($cuisine_type) {
    $sql .= " WHERE category = ?";
}

$stmt = $conn->prepare($sql);

if ($cuisine_type) {
    $stmt->bind_param("s", $cuisine_type);
}

$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $menu_items[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beverages Menu</title>
    <link rel="stylesheet" href="beverages.css">
</head>
<body>
<li><button class="sign-in"><a href="Login.php">Sign In</a></button></li>
    
    <h1>Beverages Menu</h1>

    <!-- Filter by cuisine type -->
    <form method="get" action="beverages.php">
        <label for="cuisine_type">Select Cuisine Type:</label>
        <select name="cuisine_type" id="cuisine_type">
            <option value="">All</option>
            <option value="Sri Lankan" <?php echo ($cuisine_type == "Sri Lankan") ? 'selected' : ''; ?>>Sri Lankan</option>
            <option value="Italian" <?php echo ($cuisine_type == "Italian") ? 'selected' : ''; ?>>Italian</option>
            <option value="Chinese" <?php echo ($cuisine_type == "Chinese") ? 'selected' : ''; ?>>Chinese</option>
            <option value="Russian" <?php echo ($cuisine_type == "Russian") ? 'selected' : ''; ?>>Russian</option>
            <option value="Indian" <?php echo ($cuisine_type == "Indian") ? 'selected' : ''; ?>>Indian</option>
        </select>
        <button type="submit">Filter</button>
    </form>

    <!-- Display menu items -->
    <div class="menu-items">
        <?php if (!empty($menu_items)): ?>
            <?php foreach ($menu_items as $item): ?>
                <div class="menu-item">
                    <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <p><strong>Price:</strong> LKR <?php echo htmlspecialchars($item['price']); ?></p>
                    <form action="cart.php" method="post">
                        <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($item['id']); ?>">
                        <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($item['name']); ?>">
                        <input type="hidden" name="item_price" value="<?php echo htmlspecialchars($item['price']); ?>">
                        <button type="submit" name="add_to_cart">Add To Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No menu items found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
