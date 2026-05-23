<?php
include 'conn.php'; // Include database connection

// Initialize variables
$customer_name = $phone_number = $reservation_date = $reservation_time = $number_of_guests = "";
$customer_name_err = $phone_number_err = $reservation_date_err = $reservation_time_err = $number_of_guests_err = "";

// Handle form submission for adding a new reservation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_reservation"])) {
    $customer_name = trim($_POST["customer_name"]);
    $phone_number = trim($_POST["phone_number"]);
    $reservation_date = trim($_POST["reservation_date"]);
    $reservation_time = trim($_POST["reservation_time"]);
    $number_of_guests = trim($_POST["number_of_guests"]);

    // Validate inputs
    if (empty($customer_name)) {
        $customer_name_err = "Please enter the customer name.";
    }
    if (empty($phone_number)) {
        $phone_number_err = "Please enter the phone number.";
    }
    if (empty($reservation_date)) {
        $reservation_date_err = "Please enter the reservation date.";
    }
    if (empty($reservation_time)) {
        $reservation_time_err = "Please enter the reservation time.";
    }
    if (empty($number_of_guests) || !filter_var($number_of_guests, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
        $number_of_guests_err = "Please enter a valid number of guests.";
    }

    // Check for errors before inserting into database
    if (empty($customer_name_err) && empty($phone_number_err) && empty($reservation_date_err) && empty($reservation_time_err) && empty($number_of_guests_err)) {
        $sql = "INSERT INTO reservations (CustomerName, PhoneNumber, ReservationDate, ReservationTime, NumberOfGuests) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssssi", $customer_name, $phone_number, $reservation_date, $reservation_time, $number_of_guests);

            if ($stmt->execute()) {
                header("Location: reservations.php");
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

// Fetch all reservations
$sql = "SELECT * FROM reservations ORDER BY ReservationDate, ReservationTime";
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
    <title>Table Reservations</title>
    <style>
       <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            background: url('path/to/your/background-image.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .wrapper {
            width: 80%;
            padding: 20px;
            margin: 40px auto;
            background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent background */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #333;
        }
        h3 {
            color: #555;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"], input[type="date"], input[type="time"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        .error {
            color: red;
            font-size: 0.875em;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        p {
            color: #555;
        }
    </style>
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Table Reservations</h2>

        <!-- Add New Reservation Form -->
        <h3>Add New Reservation</h3>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>" required>
                <span class="error"><?php echo $customer_name_err; ?></span>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone_number" value="<?php echo htmlspecialchars($phone_number); ?>" required>
                <span class="error"><?php echo $phone_number_err; ?></span>
            </div>
            <div class="form-group">
                <label>Reservation Date</label>
                <input type="date" name="reservation_date" value="<?php echo htmlspecialchars($reservation_date); ?>" required>
                <span class="error"><?php echo $reservation_date_err; ?></span>
            </div>
            <div class="form-group">
                <label>Reservation Time</label>
                <input type="time" name="reservation_time" value="<?php echo htmlspecialchars($reservation_time); ?>" required>
                <span class="error"><?php echo $reservation_time_err; ?></span>
            </div>
            <div class="form-group">
                <label>Number of Guests</label>
                <input type="number" name="number_of_guests" value="<?php echo htmlspecialchars($number_of_guests); ?>" min="1" required>
                <span class="error"><?php echo $number_of_guests_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" name="submit_reservation" value="Submit Reservation">
            </div>
        </form>

        <!-- Reservations List -->
        <h3>Reservations</h3>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Reservation ID</th>
                        <th>Customer Name</th>
                        <th>Phone Number</th>
                        <th>Reservation Date</th>
                        <th>Reservation Time</th>
                        <th>Number of Guests</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["ReservationID"]); ?></td>
                            <td><?php echo htmlspecialchars($row["CustomerName"]); ?></td>
                            <td><?php echo htmlspecialchars($row["PhoneNumber"]); ?></td>
                            <td><?php echo htmlspecialchars($row["ReservationDate"]); ?></td>
                            <td><?php echo htmlspecialchars($row["ReservationTime"]); ?></td>
                            <td><?php echo htmlspecialchars($row["NumberOfGuests"]); ?></td>
                            <td><?php echo htmlspecialchars($row["CreatedAt"]); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No reservations found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
