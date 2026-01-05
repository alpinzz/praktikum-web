<?php
// rooms.php
require_once 'config.php';

$search = $_GET['search'] ?? '';

$query = "SELECT * FROM rooms WHERE room_name LIKE ? ORDER BY room_name";
$searchParam = "%$search%";

$stmt = $conn->prepare($query);
$stmt->bind_param('s', $searchParam);
$stmt->execute();
$result = $stmt->get_result();
$rooms = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room List - Campus Room Booking</title>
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

    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>Available Rooms</h1>
            <div>
                <form method="GET" action="rooms.php" style="display: flex;">
                    <input type="text" name="search" placeholder="Search rooms..." 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           class="form-control" style="margin-right: 10px;">
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Room Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rooms) > 0): ?>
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
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">No rooms found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Campus Room Booking System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>