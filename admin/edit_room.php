<?php
session_start();
include('../config.php');

if(!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

$id = $_GET['id'];
$msg = "";

// Pehla room no juno data fetch karo
$res = mysqli_query($conn, "SELECT * FROM rooms WHERE id = $id");
$row = mysqli_fetch_assoc($res);

// Update Logic
if(isset($_POST['update_room'])) {
    $rname = $_POST['room_name'];
    $rtype = $_POST['room_type'];
    $price = $_POST['price_per_night'];
    
    // Photo update karvo che ke nahi?
    if(!empty($_FILES["room_img"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_" . basename($_FILES["room_img"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["room_img"]["tmp_name"], $target_file);
        
        // Navi image sathe update
        $sql = "UPDATE rooms SET room_name='$rname', room_type='$rtype', price_per_night='$price', image_url='$image_name' WHERE id=$id";
    } else {
        // Image vagar update
        $sql = "UPDATE rooms SET room_name='$rname', room_type='$rtype', price_per_night='$price' WHERE id=$id";
    }

    if(mysqli_query($conn, $sql)) {
        header("Location: manage_rooms.php");
        exit();
    } else {
        $msg = "Error updating record.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Room | StayEasy</title>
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
        .glass-card { background: rgba(255, 255, 255, 0.98); border-radius: 20px; padding: 40px; color: #333; max-width: 500px; margin: 50px auto; }
        .btn-update { background: linear-gradient(to right, #11998e, #38ef7d); border: none; color: white; font-weight: 600; border-radius: 50px; }
        .current-img { width: 100%; border-radius: 10px; margin-bottom: 15px; border: 2px solid #ddd; }
    </style>
</head>
<body>

<div class="container">
    <div class="glass-card shadow">
        <h3 class="fw-bold mb-4 text-center">Edit Room Details</h3>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3 text-center">
                <label class="small fw-bold d-block mb-2">Current Image</label>
                <img src="../uploads/<?php echo $row['image_url']; ?>" class="current-img">
            </div>

            <div class="mb-3">
                <label class="small fw-bold text-muted">Room Name</label>
                <input type="text" name="room_name" class="form-control" value="<?php echo $row['room_name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="small fw-bold text-muted">Room Type</label>
                <select name="room_type" class="form-control">
                    <option <?php if($row['room_type'] == 'Deluxe') echo 'selected'; ?>>Deluxe</option>
                    <option <?php if($row['room_type'] == 'Standard') echo 'selected'; ?>>Standard</option>
                    <option <?php if($row['room_type'] == 'Suite') echo 'selected'; ?>>Suite</option>
                    <option <?php if($row['room_type'] == 'Luxury') echo 'selected'; ?>>Luxury</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="small fw-bold text-muted">Price per Night ($)</label>
                <input type="number" name="price_per_night" class="form-control" value="<?php echo $row['price_per_night']; ?>" required>
            </div>

            <div class="mb-4">
                <label class="small fw-bold text-muted">Change Image (Leave blank to keep old)</label>
                <input type="file" name="room_img" class="form-control">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="update_room" class="btn btn-update w-100 py-2">UPDATE ROOM</button>
                <a href="manage_rooms.php" class="btn btn-secondary w-100 py-2 rounded-pill">CANCEL</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>