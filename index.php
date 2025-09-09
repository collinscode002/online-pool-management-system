<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Pool Table Booking System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            color: #333;
        }

        /* Top Nav */
        .navbar {
            background-color: #232f3e;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .navbar .logo {
            font-size: 1.5em;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .navbar .nav-links a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-size: 0.95em;
        }

        .navbar .nav-links a:hover {
            text-decoration: underline;
        }

        /* Hero Section */
        .hero {
            background: url('images/bg.jpg') no-repeat center center/cover;
            padding: 100px 20px;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3em;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 1.2em;
            margin-bottom: 30px;
        }

        .hero a.button {
            background-color: #ff9900;
            padding: 12px 25px;
            color: #000;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
        }

        .hero a.button:hover {
            background-color: #cc7a00;
        }

        /* Pool Tables Section */
        .info-section {
            padding: 40px 20px;
            background-color: #fff;
        }

        .info-section h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            max-width: 1000px;
            margin: auto;
        }

        .table-card {
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 6px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.1);
            font-size: 0.9em;
        }

        .table-card h3 {
            margin-top: 0;
        }

        .table-card p {
            margin: 5px 0;
        }

        /* Testimonials */
        .testimonials {
            background-color: #eef1f5;
            padding: 40px 20px;
            text-align: center;
        }

        .testimonials p {
            font-style: italic;
            color: #555;
        }

        /* Footer */
        footer {
            background-color: #232f3e;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: auto;
        }
    </style>
</head>
<body>

<!-- Top Navigation -->
<div class="navbar">
    <a href="index.php" class="logo">PoolPro</a>
    <div class="nav-links">
        <a href="player_login.php"><i class="fas fa-sign-in-alt"></i> Player Login</a>
        <a href="player_register.php"><i class="fas fa-user-plus"></i> Player Register</a>
        <a href="login.php"><i class="fas fa-user-shield"></i> Admin Login</a>
    </div>
</div>

<!-- Hero Section -->
<section class="hero">
    <h1>Book Your Favorite Pool Table Instantly</h1>
    <p>Join a vibrant community of players. Relax. Compete. Rack 'em up in style!</p>
    <a href="player_register.php" class="button">Get Started</a>
</section>

<!-- Pool Tables Info Section -->
<section class="info-section">
    <h2>Explore Our Tables</h2>
    <div class="tables-grid">
        <div class="table-card">
            <h3>Classic Oak Table</h3>
            <p>Status: Available</p>
            <p>Rate: Ksh 500/hour</p>
        </div>
        <div class="table-card">
            <h3>Championship Pro Table</h3>
            <p>Status: Booked</p>
            <p>Rate: Ksh 750/hour</p>
        </div>
        <div class="table-card">
            <h3>Retro Pub Table</h3>
            <p>Status: Available</p>
            <p>Rate: Ksh 300/hour</p>
        </div>
        <div class="table-card">
            <h3>Deluxe VIP Table</h3>
            <p>Status: Available</p>
            <p>Rate: Ksh 1000/hour</p>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials">
    <h2>What Players Are Saying</h2>
    <p>"Fantastic system! I never miss a game!" – Jane M.</p>
    <p>"Fast booking and awesome tables!" – Brian K.</p>
</section>

<!-- Footer -->
<footer>
    &copy; <?= date('Y') ?> PoolPro Booking System. All rights reserved.
</footer>

</body>
</html>
