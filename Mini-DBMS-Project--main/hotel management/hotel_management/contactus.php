<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) header('Location: login.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Hotel Vidarbha Heritage</title>
  <style>
    :root {
      --primary-color: #00a67d;
      --secondary-color: #ffffff;
      --background-color: #f3fdf8;
      --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      --border-radius: 12px;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--background-color);
      color: #333;
      margin: 0;
      padding: 0;
    }

    /* Navbar */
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

    /* Page Container */
    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
    }

    .card {
      background: var(--secondary-color);
      border-radius: var(--border-radius);
      padding: 30px;
      box-shadow: var(--card-shadow);
      margin-bottom: 30px;
    }

    h2, h3 {
      color: var(--primary-color);
      margin-bottom: 20px;
    }

    /* Contact Layout */
    .contact-flex {
      display: flex;
      gap: 25px;
      flex-wrap: wrap;
    }

    iframe {
      border: 0;
      border-radius: var(--border-radius);
      width: 100%;
      height: 350px;
      box-shadow: var(--card-shadow);
    }

    .get-in-touch {
      background: var(--primary-color);
      color: white;
      padding: 25px;
      border-radius: var(--border-radius);
      box-shadow: var(--card-shadow);
      flex: 1;
      min-width: 300px;
    }

    .get-in-touch ul {
      list-style: none;
      padding: 0;
      line-height: 1.8;
    }

    .get-in-touch a {
      color: white;
      text-decoration: underline;
    }

    /* Form Styling */
    form ul {
      list-style: none;
      padding: 0;
    }

    form li {
      margin-bottom: 15px;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      border-radius: var(--border-radius);
      border: 1px solid #ccc;
      font-size: 15px;
    }

    input:focus, textarea:focus {
      border-color: var(--primary-color);
      outline: none;
      box-shadow: 0 0 5px rgba(0,166,125,0.4);
    }

    button {
      background-color: var(--primary-color);
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: var(--border-radius);
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #008b69;
    }

    @media screen and (max-width: 768px) {
      .contact-flex {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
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

  <!-- Main Container -->
  <div class="container">

    <!-- Map + Get in Touch -->
    <div class="card">
      <h2>Contact Us</h2>
      <div class="contact-flex">
        <div style="flex:1; min-width:300px;">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.964681941324!2d79.08847931484291!3d21.14580078594982!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4b1c93b6b15b1%3A0x9db7e19d23e8c4e0!2sNagpur%2C%20Maharashtra%2C%20India!5e0!3m2!1sen!2sin!4v1695991234567!5m2!1sen!2sin"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

        <div class="get-in-touch">
          <h3>Get in Touch</h3>
          <ul>
            <li><strong>Address:</strong><br>Hotel Vidarbha Heritage, Near Zero Mile, Nagpur, Maharashtra, India</li>
            <li><strong>Email:</strong><br><a href="mailto:info@vidarbhaheritage.com">info@vidarbhaheritage.com</a></li>
            <li><strong>Phone:</strong><br>+91 712 1234567</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Message Form -->
    <div class="card">
      <h3>Send us a Message</h3>
      <form method="post">
        <ul>
          <li><input type="text" name="name" placeholder="Your Name" required></li>
          <li><input type="email" name="email" placeholder="Your Email" required></li>
          <li><textarea name="message" placeholder="Your Message" rows="5" required></textarea></li>
          <li style="text-align:right;">
            <button type="submit">Send Message</button>
          </li>
        </ul>
      </form>
    </div>
  </div>

  <?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
