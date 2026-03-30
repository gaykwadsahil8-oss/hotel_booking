<?php
session_start();
include('../config.php');

// Security Check
if(!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

// --- Status Update Logic (Confirm/Cancel) ---
if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    // Database ma column 'booking_status' che
    mysqli_query($conn, "UPDATE bookings SET booking_status='$status' WHERE id=$id");
    header("Location: view_bookings.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookings | StayEasy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), 
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80');
            background-size: cover; background-position: center; background-attachment: fixed; color: white;
        }
        .top-nav { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255, 255, 255, 0.2); padding: 15px 0; }
        .nav-link { color: rgba(255,255,255,0.8) !important; text-transform: uppercase; font-size: 0.85rem; margin: 0 10px; }
        .nav-link:hover, .active-link { color: #f5af19 !important; }
        .glass-card { background: rgba(255, 255, 255, 0.98); border-radius: 20px; padding: 30px; color: #333; box-shadow: 0 15px 35px rgba(0,0,0,0.5); }
        .status-badge { font-size: 0.75rem; padding: 5px 12px; border-radius: 50px; font-weight: 600; }
    </style>
</head>
<body>

<nav class="top-nav shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="text-decoration-none fw-bold fs-4" style="color: #f5af19;">STAYEASY <span style="color:white;">ADMIN</span></a>
        <div class="d-flex">
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="manage_rooms.php" class="nav-link">Rooms</a>
            <a href="view_bookings.php" class="nav-link active-link">Bookings</a>
            <a href="logout.php" class="btn btn-sm btn-outline-danger ms-3 px-3 rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="glass-card">
        <h3 class="fw-bold mb-4">Reservation Management</h3>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer Details</th>
                        <th>Room Name</th>
                        <th>Check-In/Out</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // SQL Join based on your screenshot columns
                    $query = "SELECT bookings.*, rooms.room_name 
                              FROM bookings 
                              JOIN rooms ON bookings.room_id = rooms.id 
                              ORDER BY bookings.id DESC";
                    $res = mysqli_query($conn, $query);

                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            // Column names as per your screenshot: booking_status, customer_name, customer_email, total_price
                            $status = $row['booking_status'];
                            $status_class = ($status == 'Confirmed') ? 'bg-success text-white' : (($status == 'Cancelled') ? 'bg-danger text-white' : 'bg-warning text-dark');
                            ?>
                            <tr>
                                <td class="fw-bold text-muted">#BK-<?php echo $row['id']; ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo $row['customer_name']; ?></div>
                                    <div class="small text-muted"><?php echo $row['customer_email']; ?></div>
                                    <div class="small text-muted"><?php echo $row['customer_phone']; ?></div>
                                </td>
                                <td class="fw-bold text-primary"><?php echo $row['room_name']; ?></td>
                                <td>
                                    <div class="small"><b>In:</b> <?php echo $row['check_in']; ?></div>
                                    <div class="small"><b>Out:</b> <?php echo $row['check_out']; ?></div>
                                </td>
                                <td class="fw-bold text-success">$<?php echo $row['total_price']; ?></td>
                                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                                <td>
                                    <?php if($status == 'Pending'): ?>
                                        <a href="?id=<?php echo $row['id']; ?>&status=Confirmed" class="btn btn-sm btn-success">Confirm</a>
                                        <a href="?id=<?php echo $row['id']; ?>&status=Cancelled" class="btn btn-sm btn-danger">Cancel</a>
                                    <?php else: ?>
                                        <span class="text-muted small">Done</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center py-4'>Hji sudhi koi booking nathi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>