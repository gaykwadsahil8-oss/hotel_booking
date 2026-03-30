<?php
// 1. Path sudharyo: ek step bahar config.php levu pade
include('../config.php'); 
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Room details fetch karva mate
$room_id = $_GET['room_id'];
$room_res = mysqli_query($conn, "SELECT * FROM rooms WHERE id = $room_id");
$room = mysqli_fetch_assoc($room_res);

$msg = "";

if(isset($_POST['confirm_booking'])) {
    $u_name = $_SESSION['user_name'];
    $u_email = $_SESSION['user_email']; // Session mathi email lidho
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    
    // Simple logic: total price = price_per_night
    // (Aya tame dates mathi days calculate kari ne multiply pan kari shako)
    $total = $room['price_per_night']; 

    // Tamara DB Screenshot mujab columns: room_id, customer_name, customer_email, check_in, check_out, total_price, booking_status
    $sql = "INSERT INTO bookings (room_id, customer_name, customer_email, check_in, check_out, total_price, booking_status) 
            VALUES ('$room_id', '$u_name', '$u_email', '$check_in', '$check_out', '$total', 'Pending')";
    
    if(mysqli_query($conn, $sql)) {
        $msg = "<div class='alert alert-success'>Booking Request Sent Successfully!</div>";
        // 3 second pachi redirect
        header("refresh:3;url=index.php");
    } else {
        $msg = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Your Stay | StayEasy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Poppins', sans-serif; padding-top: 50px; }
        .booking-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .room-preview { height: 100%; object-fit: cover; min-height: 300px; }
        .btn-confirm { background: linear-gradient(to right, #00d2ff, #3a7bd5); border: none; color: white; border-radius: 50px; padding: 12px; font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="booking-card row g-0">
                <div class="col-md-5">
                    <img src="../uploads/<?php echo $room['image_url']; ?>" class="room-preview w-100">
                </div>
                <div class="col-md-7 p-5">
                    <h2 class="fw-bold mb-1"><?php echo $room['room_name']; ?></h2>
                    <p class="text-muted mb-4"><?php echo $room['room_type']; ?> - Premium Luxury</p>
                    
                    <?php echo $msg; ?>

                    <form method="POST">
                        <div class="row mb-3">
                            <div class="col">
                                <label class="small fw-bold">Check-In Date</label>
                                <input type="date" name="check_in" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="small fw-bold">Check-Out Date</label>
                                <input type="date" name="check_out" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="bg-light p-3 rounded mb-4 d-flex justify-content-between">
                            <span class="fw-bold">Price Per Night:</span>
                            <span class="text-primary fw-bold">$<?php echo $room['price_per_night']; ?></span>
                        </div>

                        <button type="submit" name="confirm_booking" class="btn btn-confirm w-100">CONFIRM BOOKING</button>
                        <a href="index.php" class="btn btn-link w-100 text-muted mt-2 text-decoration-none small">Cancel and go back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>