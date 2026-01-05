<?php
// admin/validate.php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../admin_login.php');
    exit;
}

require_once '../includes/db.php';

// Handle status update
if (isset($_POST['update_status'])) {
    $bookingId = $_POST['booking_id'];
    $status = $_POST['status'];
    
    if (updateBookingStatus($bookingId, $status)) {
        // If approved, update room status to booked
        if ($status === 'approved') {
            $pdo->prepare("
                UPDATE rooms r
                JOIN bookings b ON r.id = b.room_id
                SET r.status = 'booked'
                WHERE b.id = ?
            ")->execute([$bookingId]);
        }
        
        header('Location: validate.php?updated=1');
        exit;
    } else {
        $message = '<div class="alert alert-danger">Error updating booking status.</div>';
    }
}

// Get pending bookings
$pendingBookings = $pdo->query("
    SELECT b.*, r.room_name 
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    WHERE b.status = 'pending'
    ORDER BY b.date, b.start_time
")->fetchAll();

if (isset($_GET['updated'])) {
    $message = '<div class="alert alert-success">Booking status updated successfully!</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Validation - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="add_room.php">Add Room</a></li>
                <li><a href="rooms.php">Room List</a></li>
                <li><a href="bookings.php">Booking List</a></li>
                <li><a href="validate.php" class="active">Booking Validation</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1>Booking Validation</h1>
            
            <?php echo $message ?? ''; ?>
            
            <?php if (empty($pendingBookings)): ?>
                <div class="alert alert-info">No pending bookings to validate.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>NIM</th>
                                <th>Room</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Purpose</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingBookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['nim']); ?></td>
                                <td><?php echo htmlspecialchars($booking['room_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($booking['date'])); ?></td>
                                <td>
                                    <?php 
                                    echo date('H:i', strtotime($booking['start_time'])) . ' - ' . 
                                         date('H:i', strtotime($booking['end_time'])); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($booking['purpose']); ?></td>
                                <td>
                                    <form method="POST" action="" style="display: inline-block;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" name="update_status" class="btn" 
                                                style="background-color: #28a745; margin-right: 5px;">Approve</button>
                                    </form>
                                    <form method="POST" action="" style="display: inline-block;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" name="update_status" class="btn" 
                                                style="background-color: #dc3545;">Reject</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>