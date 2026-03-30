<?php
session_start();
include('../config.php');

// Security check
if(!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

// Database mathi counts lava mate
$rooms_count = 0; 
$bookings_count = 0;

$room_query = mysqli_query($conn, "SELECT id FROM rooms");
if($room_query) $rooms_count = mysqli_num_rows($room_query);

$booking_query = mysqli_query($conn, "SELECT id FROM bookings");
if($booking_query) $bookings_count = mysqli_num_rows($booking_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | StayEasy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
        body, html {
            height: 100%;
            margin: 0;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }

        /* Horizontal Navbar - Glass Effect */
        .top-nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-text {
            font-weight: 700;
            letter-spacing: 2px;
            color: #f5af19 !important; /* Gold Color */
            text-decoration: none;
            font-size: 1.5rem;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            margin: 0 10px;
            text-transform: uppercase;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .nav-link:hover, .active-link {
            color: #f5af19 !important;
            transform: translateY(-2px);
        }

        /* Vibrant Stat Cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: 0.4s;
            color: #333;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .card-rooms:hover { background: linear-gradient(to right, #3a7bd5, #00d2ff); color: white; }
        .card-bookings:hover { background: linear-gradient(to right, #f5af19, #f12711); color: white; }
        .card-users:hover { background: linear-gradient(to right, #11998e, #38ef7d); color: white; }

        .stat-value { font-size: 3rem; font-weight: 700; }
        .stat-label { font-size: 0.9rem; text-transform: uppercase; font-weight: 600; opacity: 0.8; }

        .welcome-section {
            padding: 60px 0 40px;
            text-align: center;
        }

        .btn-action {
            background: #f5af19;
            color: black;
            font-weight: 600;
            border-radius: 50px;
            padding: 12px 30px;
            border: none;
            transition: 0.3s;
        }

        .btn-action:hover {
            background: white;
            color: #f12711;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<nav class="top-nav">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="logo-text">STAYEASY <span style="color:white;">ADMIN</span></a>
        <div class="d-flex align-items-center">
            <a href="dashboard.php" class="nav-link active-link">Dashboard</a>
            <a href="manage_rooms.php" class="nav-link">Rooms</a>
            <a href="view_bookings.php" class="nav-link">Bookings</a>
            <a href="logout.php" class="btn btn-sm btn-outline-danger ms-3 px-3 rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="welcome-section">
        <h1 class="display-4 fw-bold">Hello, Administrator!</h1>
        <p class="lead">Everything is looking great today. Here's your hotel overview.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="stat-card card-rooms">
                <div class="stat-label">Total Rooms</div>
                <div class="stat-value"><?php echo $rooms_count; ?></div>
                <p class="mb-0">Manage your inventory</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card card-bookings">
                <div class="stat-label">Total Bookings</div>
                <div class="stat-value"><?php echo $bookings_count; ?></div>
                <p class="mb-0">Current active orders</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card card-users">
                <div class="stat-label">System Status</div>
                <div class="stat-value">Online</div>
                <p class="mb-0">Server is running smooth</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <h4 class="mb-4 fw-bold">Quick Management</h4>
        <div class="d-flex justify-content-center gap-3">
            <a href="manage_rooms.php" class="btn btn-action shadow">Add New Room</a>
            <a href="view_bookings.php" class="btn btn-action shadow" style="background: white;">Check Bookings</a>
        </div>
    </div>
</div>

<footer class="text-center mt-5 py-4 opacity-50 small">
    &copy; 2026 StayEasy Hotel Group | Admin Control Panel
</footer>

</body>
</html>