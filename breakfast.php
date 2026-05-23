<?php
include 'conn.php'; 

// Initialize variables
$cuisine_type = "";
$menu_items = [];

// Handle search functionality
if (isset($_GET["cuisine_type"])) {
    $cuisine_type = $_GET["cuisine_type"];
}

// Prepare SQL query to fetch menu items based on cuisine type
$sql = "SELECT * FROM add_foods";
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
    <style>
        /* Basic styling for breakfast.php */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    color: #333;
}

h1 {
    text-align: center;
    color: #333;
}

form {
    text-align: center;
    margin-bottom: 20px;
}

.menu-items {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.menu-item {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    max-width: 300px;
    text-align: center;
}

.menu-item img {
    max-width: 100%;
    border-radius: 5px;
}

.menu-item h3 {
    color: #333;
    margin: 10px 0;
}

.menu-item p {
    color: #555;
}

button {
    background-color: #ffd700; 
    border: none;
    color: #fff;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #e6c100; 
}

    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="breakfast.css">
    <title>Breakfast Menu</title>
</head>
<body>
    <h1>Breakfast Menu</h1>

    <!-- Filter by cuisine type -->
    <form method="get" action="breakfast.php">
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
