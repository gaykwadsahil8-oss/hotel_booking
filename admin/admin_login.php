<?php
session_start();
include('../config.php'); 

if(isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Default Credentials
    if($user == "admin" && $pass == "admin123") {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_user'] = "Administrator";
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Access Denied: Invalid Credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayEasy | Staff Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body, html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
        }

        /* Background Image with subtle overlay */
        .bg-overlay {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Light & Clean Card */
        .login-card {
            background: rgba(255, 255, 255, 0.95); /* Clean White */
            padding: 50px 40px;
            width: 100%;
            max-width: 400px;
            border-radius: 15px; /* Thoda soft corners */
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            color: #333;
            border: 1px solid #eee;
        }

        .hotel-logo {
            font-family: 'Cinzel', serif;
            color: #1a1a1a;
            font-size: 2rem;
            text-align: center;
            letter-spacing: 5px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            font-size: 0.7rem;
            color: #d4af37; /* Gold Subtitle */
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 40px;
            font-weight: 600;
        }

        .form-label {
            font-size: 0.75rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .form-control {
            background: #f9f9f9;
            border: 1px solid #ddd;
            color: #333;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            background: #fff;
            border-color: #d4af37;
            color: #000;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.1);
        }

        .btn-premium {
            background: #1a1a1a;
            color: #fff;
            font-weight: 600;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            letter-spacing: 2px;
            transition: 0.4s;
            margin-top: 10px;
        }

        .btn-premium:hover {
            background: #d4af37;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        .error-box {
            background: #fff5f5;
            color: #e53e3e;
            font-size: 0.8rem;
            text-align: center;
            margin-bottom: 20px;
            border-left: 4px solid #e53e3e;
            padding: 10px;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #999;
            text-decoration: none;
            font-size: 0.75rem;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .back-home:hover { color: #1a1a1a; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="bg-overlay">
        <div class="login-card">
            <div class="hotel-logo">STAYEASY</div>
            <div class="subtitle">Administration</div>
            
            <?php if(isset($error)): ?>
                <div class="error-box"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-1">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Admin ID" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="login" class="btn btn-premium text-uppercase">Log In</button>
            </form>

            <a href="../index.php" class="back-home text-uppercase">← Return to Lobby</a>
        </div>
    </div>

</body>
</html>