<?php
// 1. Connection check
include('../config.php'); 
session_start();

// 2. Auth Check
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StayEasy | Discover Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f8f9fa; }
        .navbar { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .room-card { 
            border: none; border-radius: 20px; transition: 0.3s; 
            overflow: hidden; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex; flex-direction: column;
        }
        .room-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .room-img { height: 220px; object-fit: cover; width: 100%; }
        .btn-book { 
            background: linear-gradient(to right, #00d2ff, #3a7bd5); 
            border: none; color: white; border-radius: 50px; font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">STAYEASY</a>
        
        <div class="d-flex align-items-center">
            <a href="my_bookings.php" class="text-decoration-none text-dark small fw-bold me-3">My Bookings</a>
            
            <span class="me-3 small fw-bold text-muted border-start ps-3">
                Hi, <?php echo $_SESSION['user_name']; ?>!
            </span>
            
            <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Available <span class="text-primary">Rooms</span></h2>
    <div class="row g-4">
        <?php
        // Fetch Available Rooms
        $res = mysqli_query($conn, "SELECT * FROM rooms WHERE status='Available'");
        
        if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_assoc($res)) {
            ?>
            <div class="col-md-4">
                <div class="card room-card h-100">
                    <img src="../uploads/<?php echo $row['image_url']; ?>" class="card-img-top room-img" alt="Room Image">
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-1"><?php echo $row['room_name']; ?></h5>
                        <p class="text-muted small mb-3"><?php echo $row['room_type']; ?></p>
                        
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fs-4 fw-bold text-primary">
                                ₹<?php echo $row['price_per_night']; ?><small class="fs-6 text-muted">/night</small>
                            </span>
                            <a href="confirm_booking.php?room_id=<?php echo $row['id']; ?>" class="btn btn-book px-4">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
            }
        } else {
            echo "<div class='col-12 text-center'><p class='text-muted'>Hali koi rooms available nathi.</p></div>";
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>