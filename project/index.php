<?php
// index.php
require_once 'config.php';

// Get all rooms
$query = "SELECT * FROM rooms ORDER BY room_name";
$result = $conn->query($query);
$rooms = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Room Booking System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">Campus Room Booking</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="rooms.php">Room List</a></li>
                <li><a href="book.php">Book Room</a></li>
                <li><a href="admin_login.php">Admin Login</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Book Your Campus Room Online</h1>
            <p>Easy and convenient way to book rooms for your academic needs</p>
            <a href="book.php" class="btn">Book Now</a>
        </div>
    </section>

    <div class="table-container">
        <h2>Available Rooms</h2>
        <table>
            <thead>
                <tr>
                    <th>Room Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?php echo htmlspecialchars($room['room_name']); ?></td>
                    <td>
                        <span class="status-<?php echo $room['status']; ?>">
                            <?php echo ucfirst($room['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="book.php?room_id=<?php echo $room['id']; ?>" class="btn">Book Now</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Campus Room Booking System. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>