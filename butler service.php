<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="butler service.css">
    <title>Document</title>
</head>
<body>
  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve a Table - The Gallery Café</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>The Gallery Café</h1>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="menu.html">Menu</a></li>
                    <li><a href="reservation.html">Reservation</a></li>
                    <li><a href="index.html#about">About Us</a></li>
                    <li><a href="index.html#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="reservation" class="reservation">
        <div class="container">
            <h2>Reserve a Table</h2>
            <form action="reserve.php" method="post">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="form-group">
                    <label for="time">Time:</label>
                    <input type="time" id="time" name="time" required>
                </div>
                <div class="form-group">
                    <label for="people">Number of People:</label>
                    <input type="number" id="people" name="people" required>
                </div>
                <button type="submit">Reserve</button>
            </form>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 The Gallery Café. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
    <h2>TABLE CATEGORIES</h2>
    <div class="row">
        <div class="column">
          <img src="images/butler service 1.jpg">
          <img src="images/butler service 5.jpg">
          <img src="images/butler service 9.jpg">
          <img src="images/butler service 13.jpg">
          <img src="images/family service.jpg">
          <img src="images/family service 4.jpg">
          <img src="images/russian style.jpg">
        </div>
        <div class="column">
          <img src="images/butler service 2.jpg">
          <img src="images/butler service 6.jpg">
          <img src="images/butler service 10.jpg">
          <img src="images/butler service 14.jpg">
          <img src="images/family service  1.jpg">
          <img src="images/family service 5.jpg">
        </div>
        <div class="column">
          <img src="images/butler service 3.jpg">
          <img src="images/butler service 7.jpg">
          <img src="images/butler service 11.jpg">
          <img src="images/butler service 15.jpg">
          <img src="images/family service 2.jpg">
          <img src="images/russian style 1.jpg">
          <img src="images/russian style 3.jpg">
        </div>
        <div class="column">
          <img src="images/butler service 4.jpg">
          <img src="images/butler service 8.jpg">
          <img src="images/butler service 12.jpg">
          <img src="images/family service 3.jpg">
          <img src="images/russian style 2.jpg">
          <img src="images/russian style 4.jpg">
        </div>
      </div>
</body>
</html>