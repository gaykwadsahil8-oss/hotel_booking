<?php
session_start();
include('../config.php');

// Security Check
if(!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

$msg = "";

// --- 1. DELETE LOGIC ---
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Pehla image nu naam gotiye
    $img_res = mysqli_query($conn, "SELECT image_url FROM rooms WHERE id = $id");
    $img_data = mysqli_fetch_assoc($img_res);
    $img_name = $img_data['image_url'];

    // Room delete karo
    if(mysqli_query($conn, "DELETE FROM rooms WHERE id = $id")) {
        if(!empty($img_name) && file_exists("../uploads/" . $img_name)) {
            unlink("../uploads/" . $img_name);
        }
        header("Location: manage_rooms.php");
        exit();
    }
}

// --- 2. ADD ROOM LOGIC (Tari DB Screenshot mujab) ---
if(isset($_POST['add_room'])) {
    $rname = $_POST['room_name'];
    $rtype = $_POST['room_type'];
    $price = $_POST['price_per_night'];
    
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

    $image_name = time() . "_" . basename($_FILES["room_img"]["name"]);
    $target_file = $target_dir . $image_name;

    if(move_uploaded_file($_FILES["room_img"]["tmp_name"], $target_file)) {
        // SQL query with your exact column names: room_name, room_type, price_per_night, image_url
        $query = "INSERT INTO rooms (room_name, room_type, price_per_night, image_url, status) 
                  VALUES ('$rname', '$rtype', '$price', '$image_name', 'Available')";
        
        if(mysqli_query($conn, $query)) {
            $msg = "Room Added Successfully!";
        } else {
            $msg = "DB Error: " . mysqli_error($conn);
        }
    } else {
        $msg = "Error: Photo upload fail thayo.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Rooms | StayEasy Admin</title>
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
        .nav-link { color: rgba(255,255,255,0.8) !important; text-transform: uppercase; font-size: 0.85rem; margin: 0 10px; transition: 0.3s; }
        .nav-link:hover, .active-link { color: #f5af19 !important; transform: translateY(-2px); }
        .glass-card { background: rgba(255, 255, 255, 0.98); border-radius: 20px; padding: 30px; color: #333; box-shadow: 0 15px 35px rgba(0,0,0,0.5); }
        .btn-vibrant { background: linear-gradient(to right, #f5af19, #f12711); border: none; color: white; font-weight: 600; border-radius: 50px; transition: 0.3s; }
        .btn-vibrant:hover { transform: scale(1.03); box-shadow: 0 5px 15px rgba(241, 39, 17, 0.4); }
        .room-img-preview { width: 80px; height: 55px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
        .table thead { background: #1a1a1a; color: white; }
    </style>
</head>
<body>

<nav class="top-nav shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="text-decoration-none fw-bold fs-4" style="color: #f5af19; letter-spacing: 2px;">STAYEASY <span style="color:white;">ADMIN</span></a>
        <div class="d-flex align-items-center">
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="manage_rooms.php" class="nav-link active-link">Rooms</a>
            <a href="logout.php" class="btn btn-sm btn-outline-danger ms-3 px-3 rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="glass-card">
                <h4 class="fw-bold mb-4 text-center">Add New Room</h4>
                <?php if($msg != "") echo "<div class='alert alert-primary py-2 small text-center'>$msg</div>"; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Room Name / No</label>
                        <input type="text" name="room_name" class="form-control" placeholder="Ex: Deluxe 101" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Room Type</label>
                        <select name="room_type" class="form-control">
                            <option>Deluxe</option>
                            <option>Luxury Suite</option>
                            <option>Standard</option>
                            <option>Premium</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Price ($)</label>
                        <input type="number" name="price_per_night" class="form-control" placeholder="99" required>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-muted">Room Photo</label>
                        <input type="file" name="room_img" class="form-control" required>
                    </div>
                    <button type="submit" name="add_room" class="btn btn-vibrant w-100 py-2 mt-2">SAVE TO INVENTORY</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card">
                <h4 class="fw-bold mb-4">Current Rooms</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM rooms ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($res)) {
                                $img = !empty($row['image_url']) ? "../uploads/".$row['image_url'] : "https://via.placeholder.com/80x55";
                                ?>
                                <tr>
                                    <td><img src="<?php echo $img; ?>" class="room-img-preview"></td>
                                    <td class="fw-bold"><?php echo $row['room_name']; ?></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $row['room_type']; ?></span></td>
                                    <td class="text-primary fw-bold">$<?php echo $row['price_per_night']; ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="edit_room.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sachu delete karvu che?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center mt-5 py-4 opacity-50 small" style="color:white;">
    &copy; 2026 StayEasy Hotel Group | Admin Control
</footer>

</body>
</html>