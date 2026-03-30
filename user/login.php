<?php
include('../config.php'); 
session_start();
$error = "";

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
    
    if(mysqli_num_rows($res) == 1) {
        $user = mysqli_fetch_assoc($res);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['customer_name'];
        header('Location: index.php'); 
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | StayEasy Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80');
            background-size: cover; font-family: 'Poppins', sans-serif;
        }
        .glass-login {
            background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(15px);
            padding: 40px; border-radius: 25px; border: 1px solid rgba(255,255,255,0.2);
            width: 100%; max-width: 400px; color: white; box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255,255,255,0.3);
            color: white; border-radius: 50px; padding: 12px 20px;
        }
        .form-control:focus { background: rgba(255, 255, 255, 0.2); color: white; border-color: #00d2ff; box-shadow: none; }
        .btn-premium {
            background: linear-gradient(to right, #00d2ff, #3a7bd5);
            border: none; color: white; font-weight: 600; border-radius: 50px; padding: 12px; transition: 0.3s;
        }
        .btn-premium:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 210, 255, 0.4); color: white; }
        .back-link { color: rgba(255,255,255,0.7); transition: 0.3s; font-size: 0.9rem; }
        .back-link:hover { color: #00d2ff; text-decoration: none; }
    </style>
</head>
<body>

<div class="glass-login text-center">
    <h2 class="fw-bold mb-2">Welcome <span style="color: #00d2ff;">Back!</span></h2>
    <p class="small opacity-75 mb-4">Login to your premium account</p>

    <?php if($error!="") echo "<div class='alert alert-danger py-2 small bg-danger text-white border-0'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3 text-start">
            <label class="small fw-bold ms-3 mb-1">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
        </div>
        <div class="mb-4 text-start">
            <label class="small fw-bold ms-3 mb-1">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" name="login" class="btn btn-premium w-100 mb-3">SIGN IN</button>
    </form>
    
    <div class="mt-3">
        <p class="small mb-1">New here? <a href="register.php" class="text-info fw-bold text-decoration-none">Create Account</a></p>
        
        <hr style="border-top: 1px solid rgba(255,255,255,0.1);">
        <a href="../index.php" class="back-link">
            <i class="bi bi-arrow-left-circle me-1"></i> Back to Selection Page
        </a>
    </div>
</div>

</body>
</html>