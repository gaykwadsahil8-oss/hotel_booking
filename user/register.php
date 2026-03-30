<?php
include('../config.php');
$msg = "";

if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $msg = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (customer_name, email, customer_phone, password) VALUES ('$name', '$email', '$phone', '$pass')";
        if(mysqli_query($conn, $sql)) {
            header("Location: login.php");
            exit();
        } else { $msg = "Error: " . mysqli_error($conn); }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | StayEasy Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80');
            background-size: cover; font-family: 'Poppins', sans-serif;
        }
        .glass-reg {
            background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(15px);
            padding: 40px; border-radius: 25px; border: 1px solid rgba(255,255,255,0.2);
            width: 100%; max-width: 450px; color: white;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255,255,255,0.3);
            color: white; border-radius: 50px; padding: 10px 20px;
        }
        .btn-reg {
            background: linear-gradient(to right, #00d2ff, #3a7bd5);
            border: none; color: white; font-weight: 600; border-radius: 50px; padding: 12px;
        }
    </style>
</head>
<body>

<div class="glass-reg">
    <h2 class="fw-bold text-center mb-4">Join <span style="color: #00d2ff;">StayEasy</span></h2>
    <?php if($msg!="") echo "<div class='alert alert-danger py-1 small'>$msg</div>"; ?>
    
    <form method="POST">
        <div class="mb-3">
            <label class="small ms-3 mb-1">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="John Doe" required>
        </div>
        <div class="mb-3">
            <label class="small ms-3 mb-1">Email</label>
            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
        </div>
        <div class="mb-3">
            <label class="small ms-3 mb-1">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="+91 987..." required>
        </div>
        <div class="mb-4">
            <label class="small ms-3 mb-1">Create Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" name="register" class="btn btn-reg w-100">CREATE ACCOUNT</button>
    </form>
    <p class="text-center mt-3 small">Already a member? <a href="login.php" class="text-info fw-bold text-decoration-none">Login</a></p>
</div>

</body>
</html>