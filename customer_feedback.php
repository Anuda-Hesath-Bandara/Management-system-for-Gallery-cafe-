<?php
include 'conn.php'; // Include database connection

// Initialize variables
$customer_id = $rating = $comments = "";
$customer_id_err = $rating_err = $comments_err = "";

// Handle form submission for adding new feedback
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_feedback"])) {
    $customer_id = trim($_POST["customer_id"]);
    $rating = trim($_POST["rating"]);
    $comments = trim($_POST["comments"]);

    // Validate inputs
    if (empty($customer_id) || !filter_var($customer_id, FILTER_VALIDATE_INT)) {
        $customer_id_err = "Please enter a valid customer ID.";
    }
    if (empty($rating) || !filter_var($rating, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 5]])) {
        $rating_err = "Please provide a rating between 1 and 5.";
    }
    if (empty($comments)) {
        $comments_err = "Please enter your feedback.";
    }

    // Check for errors before inserting into database
    if (empty($customer_id_err) && empty($rating_err) && empty($comments_err)) {
        $sql = "INSERT INTO Feedback (CustomerID, Rating, Comments) VALUES (?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("iis", $customer_id, $rating, $comments);

            if ($stmt->execute()) {
                header("Location: customer_feedback.php");
                exit;
            } else {
                echo "Error: Could not execute the query.";
            }

            $stmt->close();
        } else {
            echo "Error: Could not prepare the query.";
        }
    }
}

// Fetch all customer feedback
$sql = "SELECT * FROM Feedback ORDER BY FeedbackDate DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error: Could not execute the query.");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Feedback</title>
    <style>
        body { font: 14px sans-serif; }
        .wrapper { width: 80%; padding: 20px; margin: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        .error { color: red; }
        .form-group { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Customer Feedback</h2>

        <!-- Add New Feedback Form -->
        <h3>Add New Feedback</h3>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Customer ID</label>
                <input type="number" name="customer_id" value="<?php echo htmlspecialchars($customer_id); ?>" required>
                <span class="error"><?php echo $customer_id_err; ?></span>
            </div>
            <div class="form-group">
                <label>Rating (1-5)</label>
                <input type="number" name="rating" value="<?php echo htmlspecialchars($rating); ?>" min="1" max="5" required>
                <span class="error"><?php echo $rating_err; ?></span>
            </div>
            <div class="form-group">
                <label>Comments</label>
                <textarea name="comments" rows="6" required><?php echo htmlspecialchars($comments); ?></textarea>
                <span class="error"><?php echo $comments_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" name="submit_feedback" value="Submit Feedback">
            </div>
        </form>

        <!-- Feedback List -->
        <h3>Feedback</h3>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Feedback ID</th>
                        <th>Customer ID</th>
                        <th>Rating</th>
                        <th>Comments</th>
                        <th>Feedback Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["FeedbackID"]); ?></td>
                            <td><?php echo htmlspecialchars($row["CustomerID"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Rating"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Comments"]); ?></td>
                            <td><?php echo htmlspecialchars($row["FeedbackDate"]); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No feedback found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
