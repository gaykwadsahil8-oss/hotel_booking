<?php
include('../config.php');
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$u_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | StayEasy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f8f9fa; }
        .navbar { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .status-badge { padding: 5px 15px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-confirmed { background: #d4edda; color: #155724; }
        .bg-cancelled { background: #f8d7da; color: #721c24; }
        .booking-card { border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">STAYEASY</a>
        <div class="d-flex align-items-center">
            <a href="index.php" class="btn btn-sm btn-outline-primary rounded-pill me-2">Back to Rooms</a>
            <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h3 class="fw-bold mb-4">Your <span class="text-primary">Booking History</span></h3>
    
    <div class="card booking-card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Booking ID</th>
                        <th>Room Name</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // SQL Join based on your tables
                    $query = "SELECT bookings.*, rooms.room_name 
                              FROM bookings 
                              JOIN rooms ON bookings.room_id = rooms.id 
                              WHERE bookings.customer_name = '$u_name' 
                              ORDER BY bookings.id DESC";
                    
                    $res = mysqli_query($conn, $query);

                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            $status = $row['booking_status'];
                            $class = ($status == 'Confirmed') ? 'bg-confirmed' : (($status == 'Cancelled') ? 'bg-cancelled' : 'bg-pending');
                    ?>
                    <tr>
                        <td class="fw-bold text-muted">#BK-<?php echo $row['id']; ?></td>
                        <td class="fw-bold"><?php echo $row['room_name']; ?></td>
                        <td><?php echo $row['check_in']; ?></td>
                        <td><?php echo $row['check_out']; ?></td>
                        <td class="text-primary fw-bold">$<?php echo $row['total_price']; ?></td>
                        <td><span class="status-badge <?php echo $class; ?>"><?php echo $status; ?></span></td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Tame haji sudhi koi booking nathi karyu.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>