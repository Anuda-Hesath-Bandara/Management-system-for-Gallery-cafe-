<?php
include 'conn.php'; // Include database connection

// Initialize variables
$report_date = $report_content = "";
$report_date_err = $report_content_err = "";

// Handle form submission for adding a new report
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_report"])) {
    $report_date = trim($_POST["report_date"]);
    $report_content = trim($_POST["report_content"]);

    // Validate inputs
    if (empty($report_date)) {
        $report_date_err = "Please enter the report date.";
    }
    if (empty($report_content)) {
        $report_content_err = "Please enter the report content.";
    }

    // Check for errors before inserting into database
    if (empty($report_date_err) && empty($report_content_err)) {
        $sql = "INSERT INTO reports (report_date, report_content) VALUES (?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ss", $report_date, $report_content);

            if ($stmt->execute()) {
                header("Location: daily_reports.php");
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

// Fetch all daily reports
$sql = "SELECT * FROM reports ORDER BY report_date DESC";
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
    <title>Daily Reports</title>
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
        <h2>Daily Reports</h2>

        <!-- Add New Report Form -->
        <h3>Add New Report</h3>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Report Date</label>
                <input type="date" name="report_date" value="<?php echo htmlspecialchars($report_date); ?>" required>
                <span class="error"><?php echo $report_date_err; ?></span>
            </div>
            <div class="form-group">
                <label>Report Content</label>
                <textarea name="report_content" rows="6" required><?php echo htmlspecialchars($report_content); ?></textarea>
                <span class="error"><?php echo $report_content_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" name="submit_report" value="Submit Report">
            </div>
        </form>

        <!-- Reports List -->
        <h3>Reports</h3>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Report Date</th>
                        <th>Report Content</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["report_date"]); ?></td>
                            <td><?php echo htmlspecialchars($row["report_content"]); ?></td>
                            <td><?php echo htmlspecialchars($row["submitted_at"]); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No reports found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
