<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Forms</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <h2>User Login</h2>
            <form id="user-login-form" action="user-login.php" method="post">
                <label for="user-username">Username:</label>
                <input type="text" id="user-username" name="username" required>
                <label for="user-password">Password:</label>
                <input type="password" id="user-password" name="password" required>
                <button type="submit" class="btn">Login</button>
            </form>
        </div>

        <div class="login-form">
            <h2>Admin Login</h2>
            <form id="admin-login-form">
                <label for="admin-username">Username:</label>
                <input type="text" id="admin-username" name="username" required>
                <label for="admin-password">Password:</label>
                <input type="password" id="admin-password" name="password" required>
                <button type="submit" class="btn">Login</button>
            </form>
        </div>

        <div class="login-form">
            <h2>Staff Login</h2>
            <form id="staff-login-form" action="staff-login.php" method="post">
                <label for="staff-username">Username:</label>
                <input type="text" id="staff-username" name="username" required>
                <label for="staff-password">Password:</label>
                <input type="password" id="staff-password" name="password" required>
                <button type="submit" class="btn">Login</button>
            </form>
        </div>
    </div>

    <script>
            document.getElementById('admin-login-form').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting normally
            
            // Retrieve username and password input values
            const username = document.getElementById('admin-username').value;
            const password = document.getElementById('admin-password').value;

            // Get the error message paragraph
            const errorMessage = document.getElementById('admin-error-message');

            // Check if the credentials are correct
            if (username === 'Nadil' && password === '1234') {
                window.location.href = 'Admin.html'; // Redirect to the Admin.html page
            } else {
                errorMessage.textContent = 'Invalid username or password'; // Show an error message
                errorMessage.style.color = 'red'; // Set the error message color
            }
        });
    </script>
    </script>
</body>
</html>
