<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayEasy | Premium Stay</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
        body, html {
            height: 100%;
            margin: 0;
            /* Background Image */
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-container {
            width: 100%;
            max-width: 900px;
            padding: 20px;
        }

        .welcome-text {
            color: white;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
            margin-bottom: 40px;
        }

        /* Colourful Cards */
        .portal-card {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            transition: 0.4s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            height: 100%;
        }

        /* User Card - Blue/Cyan Theme */
        .user-card:hover {
            transform: scale(1.05);
            background: #00d2ff; /* Bright Blue */
            background: -webkit-linear-gradient(to right, #3a7bd5, #00d2ff);
            background: linear-gradient(to right, #3a7bd5, #00d2ff);
            color: white;
        }

        /* Admin Card - Red/Orange Theme */
        .admin-card:hover {
            transform: scale(1.05);
            background: #f12711; /* Bright Orange/Red */
            background: -webkit-linear-gradient(to right, #f5af19, #f12711);
            background: linear-gradient(to right, #f5af19, #f12711);
            color: white;
        }

        .btn-custom {
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: bold;
            text-transform: uppercase;
            border: 2px solid transparent;
        }

        .btn-user { background: #3a7bd5; color: white; }
        .btn-admin { background: #f12711; color: white; }

        .portal-card:hover .btn-custom {
            background: white;
            color: #333;
        }

        .icon-size { font-size: 60px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="main-container text-center">
    <div class="welcome-text">
        <h1 class="display-3 fw-bold">STAYEASY <span style="color: #f5af19;">HOTEL</span></h1>
        <p class="lead fw-bold">Select your journey. Premium Experience Awaits.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="portal-card user-card">
                <div class="icon-size">🏨</div>
                <h2 class="fw-bold">User Portal</h2>
                <p>Book luxury rooms at best prices.</p>
                <a href="user/login.php" class="btn btn-custom btn-user mt-3">Explore Rooms</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="portal-card admin-card">
                <div class="icon-size">🔐</div>
                <h2 class="fw-bold">Admin Portal</h2>
                <p>Manage bookings and site settings.</p>
                <a href="admin/admin_login.php" class="btn btn-custom btn-admin mt-3">Staff Login</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>