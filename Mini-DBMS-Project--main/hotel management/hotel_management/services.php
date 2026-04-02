<?php
require_once 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel Services - Hotel Vidarbha Heritage</title>
    <style>
        :root {
            --primary-color: #00a67d;
            --secondary-color: #ffffff;
            --background-color: #f3fdf8;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--background-color);
            color: #333;
        }

        /* Top Navigation Bar */
        .topbar {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--card-shadow);
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        /* Main Container */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .container h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 30px;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .service-card {
            background-color: var(--secondary-color);
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: transform 0.2s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-icon {
            font-size: 40px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .service-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .service-desc {
            font-size: 14px;
            color: #555;
        }

        @media screen and (max-width: 768px) {
            .nav-links {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }

            .nav-links a {
                margin: 8px 0;
            }
        }
    </style>
    <!-- OPTIONAL: Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <div class="logo">Hotel Vidarbha Heritage</div>
    <div class="nav-links">
        <a href="customer_dashboard.php">Dashboard</a>
        <a href="services.php">Services</a>
        <a href="book_room.php">Book Room</a>
        <a href="contactus.php">Contact Us</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <h2>Our Services</h2>
    <div class="services-grid">
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-concierge-bell"></i></div>
            <div class="service-title">Room Service</div>
            <div class="service-desc">24/7 room service with gourmet dining at your door.</div>
        </div>
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-wifi"></i></div>
            <div class="service-title">Free Wi-Fi</div>
            <div class="service-desc">High-speed internet throughout the hotel, free of charge.</div>
        </div>
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-utensils"></i></div>
            <div class="service-title">Restaurant</div>
            <div class="service-desc">Multi-cuisine dining with fresh ingredients and great ambiance.</div>
        </div>
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-spa"></i></div>
            <div class="service-title">Spa & Wellness</div>
            <div class="service-desc">Relax and rejuvenate with our premium spa and massage services.</div>
        </div>
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-dumbbell"></i></div>
            <div class="service-title">Fitness Center</div>
            <div class="service-desc">State-of-the-art gym to keep you fit during your stay.</div>
        </div>
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-tshirt"></i></div>
            <div class="service-title">Laundry Service</div>
            <div class="service-desc">On-demand laundry and dry-cleaning services available.</div>
        </div>
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-car-side"></i></div>
            <div class="service-title">Airport Pickup</div>
            <div class="service-desc">Safe and comfortable pickup and drop from the airport.</div>
        </div>
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-briefcase"></i></div>
            <div class="service-title">Conference Room</div>
            <div class="service-desc">Modern business facilities for your meetings and events.</div>
        </div>
    </div>
</div>

</body>
</html>
