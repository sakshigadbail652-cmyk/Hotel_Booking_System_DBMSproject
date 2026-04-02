<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hotel Vidarbha Heritage | Home</title>

<style>
/* Reset */
* {
  margin: 0; padding: 0; box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}
body {
  background: #fafafa;
  color: #333;
  overflow-x: hidden;
}

/* Navbar */
.navbar {
  background: linear-gradient(90deg, #b68c10, #d4a017);
  padding: 18px 6%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  z-index: 99;
}
.navbar h1 {
  font-size: 1.8rem;
  font-weight: 700;
  color: #fff;
}
.navbar h1 span {
  color: #222;
}
.navbar nav a {
  margin: 0 12px;
  text-decoration: none;
  color: #fff;
  font-weight: 500;
  transition: color 0.3s;
}
.navbar nav a:hover {
  color: #222;
}
.btn-login {
  background: #fff;
  color: #b68c10 !important;
  padding: 8px 16px;
  border-radius: 6px;
  font-weight: 600;
  text-decoration: none;
  transition: background 0.3s;
}
.btn-login:hover {
  background: #222;
  color: #fff !important;
}

/* Hero */
.hero {
  background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
  color: #fff;
  height: 90vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  position: relative;
}
.hero::after {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.55);
}
.hero-content {
  position: relative;
  z-index: 1;
}
.hero h2 {
  font-size: 2.8rem;
  margin-bottom: 10px;
}
.hero h2 span {
  color: #d4a017;
}
.hero p {
  font-size: 1.2rem;
  margin-bottom: 20px;
}
.btn-primary {
  background: #d4a017;
  color: #fff;
  padding: 12px 28px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}
.btn-primary:hover {
  background: #b68c10;
}

/* Sections */
.section {
  padding: 70px 8%;
  text-align: center;
}
.section h2 {
  font-size: 2.2rem;
  margin-bottom: 30px;
  color: #222;
  position: relative;
}
.section h2::after {
  content: "";
  width: 70px;
  height: 4px;
  background: #d4a017;
  display: block;
  margin: 10px auto;
  border-radius: 2px;
}

/* Services */
.services-container {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 25px;
}
.service-card {
  background: #fff;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  width: 300px;
  transition: transform 0.3s, box-shadow 0.3s;
}
.service-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.service-card img {
  width: 100%;
  border-radius: 10px;
  height: 180px;
  object-fit: cover;
  margin-bottom: 15px;
}

/* Gallery */
.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 20px;
}
.gallery-grid img {
  width: 100%;
  border-radius: 12px;
  transition: transform 0.3s;
  height: 200px;
  object-fit: cover;
}
.gallery-grid img:hover {
  transform: scale(1.05);
}

/* Contact */
.contact {
  background: #fff8e1;
  border-top: 3px solid #d4a017;
}
.contact p {
  margin: 8px 0;
  font-size: 1.1rem;
}
.map {
  margin-top: 20px;
  display: flex;
  justify-content: center;
}
iframe {
  width: 80%;
  height: 300px;
  border: 0;
  border-radius: 10px;
}

/* Footer */
footer {
  background: #222;
  color: #ddd;
  text-align: center;
  padding: 25px 0;
}
footer span {
  color: #d4a017;
}

/* Popup Registration Form */
.popup {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
  z-index: 1000;
}
.popup-content {
  background: #fff;
  padding: 30px;
  border-radius: 10px;
  width: 350px;
  text-align: center;
  position: relative;
  animation: popIn 0.4s ease;
}
@keyframes popIn {
  from {transform: scale(0.8); opacity: 0;}
  to {transform: scale(1); opacity: 1;}
}
.popup-content h3 {
  color: #b68c10;
  margin-bottom: 15px;
}
.popup-content input, .popup-content button {
  width: 100%;
  margin: 8px 0;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
}
.popup-content button {
  background: #d4a017;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  border: none;
  transition: 0.3s;
}
.popup-content button:hover {
  background: #b68c10;
}
.close-btn {
  position: absolute;
  right: 15px; top: 10px;
  font-size: 20px;
  cursor: pointer;
  color: #666;
}
.close-btn:hover { color: red; }

@media (max-width: 768px) {
  .navbar {flex-direction: column;}
  .services-container {flex-direction: column;}
  iframe {width: 100%;}
}
</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
  <h1>Hotel <span>Vidarbha Heritage</span></h1>
  <nav>
    <a href="#home">Home</a>
    <a href="#services">Services</a>
    <a href="#photos">Gallery</a>
    <a href="#contact">Contact</a>
    <a href="login.php" class="btn-login">Login</a>
  </nav>
</div>

<!-- Hero -->
<section id="home" class="hero">
  <div class="hero-content">
    <h2>Welcome to <span>Hotel Vidarbha Heritage</span></h2>
    <p>Experience comfort and luxury in the heart of Vidarbha.</p>
    <a href="#" class="btn-primary" onclick="openPopup()">Book Your Stay</a>
  </div>
</section>


<!-- Services -->
<section id="services" class="section">
  <h2>Our Services</h2>
  <div class="services-container">
    <div class="service-card">
      <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="Rooms">
      <h3>Luxury Rooms</h3>
      <p>Spacious rooms designed with elegance and modern comfort.</p>
    </div>
   <div class="service-card">
 <img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=900&q=80" alt="Restaurant Interior">


  <h3>Restaurant</h3>
  <p>Fine dining experience with authentic Maharashtrian cuisine.</p>
</div>

    <div class="service-card">
      <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="Event Hall">
      <h3>Event Spaces</h3>
      <p>Celebrate special moments with our spacious banquet halls.</p>
    </div>
  </div>
</section>

<!-- Gallery -->
<section id="photos" class="section gallery">
  <h2>Our Gallery</h2>
  <div class="gallery-grid">
    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80" alt="Hotel Room">
<img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=800&q=80" alt="Hotel Exterior">
<img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80" alt="Lobby">
<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="Hotel Dining">


  </div>
</section>

<!-- Contact -->
<section id="contact" class="section contact">
  <h2>Contact Us</h2>
  <p>📍   Nagpur, Maharashtra</p>
  <p>📞 +91 98765 43210</p>
  <p>✉️ info@vidarbhaheritage.com</p>
  <div class="map">
    <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.964681941324!2d79.08847931484291!3d21.14580078594982!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4b1c93b6b15b1%3A0x9db7e19d23e8c4e0!2sNagpur%2C%20Maharashtra%2C%20India!5e0!3m2!1sen!2sin!4v1695991234567!5m2!1sen!2sin"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
          </iframe>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>© 2025 <span>Hotel Vidarbha Heritage</span>. All rights reserved.</p>
</footer>

<!-- Popup Register Form -->
<div id="popup" class="popup">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup()">&times;</span>
    <h3>Register Now</h3>
    <form action="register.php" method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required><button type="submit">Register</button>
    </form>
  </div>
</div>

<script>
function openPopup(){ document.getElementById('popup').style.display='flex'; }
function closePopup(){ document.getElementById('popup').style.display='none'; }
</script>

</body>
</html>
