<?php
session_start();

// Initialize cart if not already set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if (isset($_POST['add_to_cart'])) {
    $item_id = $_POST['item_id'];
    $item_name = $_POST['item_name'];
    $item_price = $_POST['item_price'];

    // Check if item is already in cart
    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$item_id] = [
            'name' => $item_name,
            'price' => $item_price,
            'quantity' => 1
        ];
    }
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $item_id = $_GET['remove'];
    unset($_SESSION['cart'][$item_id]);
}

// Handle bill printing
$bill_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $bill_total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
    <style>
        /* Basic styling for cart.php */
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

table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

th {
    background-color: #f2f2f2;
}

.bill {
    text-align: center;
    margin: 20px;
}

.bill p {
    font-size: 1.5em;
    font-weight: bold;
}

button {
    background-color: #ffd700; 
    border: none;
    color: #fff;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #e6c100; 
}

a {
    display: block;
    text-align: center;
    margin: 20px;
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>
    <h1>Your Cart</h1>

    <!-- Cart Items -->
    <table>
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($_SESSION['cart'])): ?>
                <?php foreach ($_SESSION['cart'] as $item_id => $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>LKR <?php echo htmlspecialchars($item['price']); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td>LKR <?php echo htmlspecialchars($item['price'] * $item['quantity']); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo htmlspecialchars($item_id); ?>">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No items in cart.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Bill -->
    <div class="bill">
        <h2>Bill</h2>
        <p>Total Amount: LKR <?php echo number_format($bill_total, 2); ?></p>
        <button onclick="window.print()">Print Bill</button>
    </div>

    <!-- Link to go back to menu -->
    <a href="breakfast.php">Back to Breakfast Menu</a>
    <a href="lunch.php">Back to Lunch Menu</a>
    <a href="dinner.php">Back to Dinner Menu</a>
    <a href="desserts.php">Back to Desserts Menu</a>
    <a href="beverages.php">Back to Beverages Menu</a>
</body>
</html>
