<?php
require_once 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];

$recent_res = null;
$stmt = $mysqli->prepare("SELECT r.*, rm.number AS room_number FROM reservations r LEFT JOIN rooms rm ON r.room_id=rm.id WHERE r.user_id = ? ORDER BY r.id DESC LIMIT 1");
if ($stmt) {
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    $recent_res = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$vacant_total = 0;
$vacant_by_type = [];
$q = $mysqli->query("SELECT COUNT(*) AS cnt FROM rooms WHERE status='available'");
if ($q) { $vacant_total = intval($q->fetch_assoc()['cnt']); }
$qt = $mysqli->query("SELECT type, COUNT(*) AS cnt FROM rooms WHERE status='available' GROUP BY type ORDER BY cnt DESC");
if ($qt) {
    while ($r = $qt->fetch_assoc()) { $vacant_by_type[$r['type']] = intval($r['cnt']); }
}

$profile = $mysqli->query('SELECT phone, adhar, gender, blood_group FROM users WHERE id = ' . intval($user['id']))->fetch_assoc() ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Dashboard - Hotel Vidarbha Heritage</title>
<style>
:root {
  --primary: #009879;
  --primary-dark: #00785e;
  --light-bg: #f3fdf8;
  --white: #ffffff;
  --text: #333;
  --radius: 16px;
  --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  --gradient: linear-gradient(135deg, #00b894, #00cec9);
}

body {
  font-family: 'Segoe UI', sans-serif;
  background: var(--light-bg);
  margin: 0;
  color: var(--text);
}

/* Header Bar */
.topbar {
  background: var(--gradient);
  color: #fff;
  padding: 15px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: var(--shadow);
}
.logo {
  font-size: 22px;
  font-weight: bold;
  letter-spacing: 0.5px;
}
.nav-links a {
  color: #fff;
  text-decoration: none;
  margin-left: 25px;
  font-weight: 500;
  transition: 0.3s;
}
.nav-links a:hover {
  color: #e3ffe6;
  text-decoration: underline;
}

/* Dashboard */
.dashboard-container {
  max-width: 1200px;
  margin: 40px auto;
  padding: 0 20px;
}

/* Card Styles */
.card-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 20px;
  margin-bottom: 25px;
}
.card {
  background: var(--white);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 20px;
  transition: 0.3s;
}
.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
}
.card h3 {
  color: var(--primary);
  margin-bottom: 12px;
}

/* Inner grids */
.room-list div {
  display: flex;
  justify-content: space-between;
  margin: 5px 0;
  font-size: 15px;
}

/* Panels */
.main-panels {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 20px;
}
.panel {
  background: var(--white);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 25px;
}
.panel h3 {
  color: var(--primary-dark);
  margin-bottom: 10px;
}
.panel iframe {
  border: none;
  width: 100%;
  height: 260px;
  border-radius: 10px;
}
.panel ul {
  padding-left: 20px;
  line-height: 1.6;
}

/* Flash Message */
.site-flash {
  background: #d0f5e1;
  color: #064c39;
  border-left: 5px solid var(--primary);
  padding: 10px 14px;
  margin: 15px auto;
  max-width: 800px;
  border-radius: 8px;
  font-weight: 600;
  box-shadow: var(--shadow);
  text-align: center;
}

/* Responsive */
@media(max-width: 768px) {
  .topbar {
    flex-direction: column;
    text-align: center;
  }
  .nav-links {
    margin-top: 10px;
  }
}
</style>
</head>
<body>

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

<?php if (!empty($_SESSION['flash'])): ?>
  <div class="site-flash"><?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
<?php endif; ?>

<div class="dashboard-container">

  <!-- Top Info Cards -->
  <div class="card-grid">
    <div class="card">
      <h3>Available Rooms</h3>
      <p><strong><?= $vacant_total ?></strong></p>
      <div class="room-list">
        <?php foreach ($vacant_by_type as $t => $c): ?>
          <div><span><?= htmlspecialchars($t) ?></span> <strong><?= $c ?></strong></div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <h3>Welcome</h3>
      <p><strong><?= htmlspecialchars($user['name']) ?></strong></p>
    </div>

    <div class="card">
      <h3>Email</h3>
      <p><strong><?= htmlspecialchars($user['email']) ?></strong></p>
    </div>
  </div>

  <!-- Calendar + Guest Instructions -->
  <div class="main-panels">
    <div class="panel">
      <h3>Google Calendar</h3>
      <iframe src="https://calendar.google.com/calendar/embed?height=260&wkst=1&bgcolor=%23ffffff&ctz=Asia%2FKolkata"></iframe>
    </div>

    <div class="panel">
      <h3>Guest Instructions</h3>
      <ul>
        <li><strong>Book a room:</strong> <a href="book_room.php">Book Room</a> to reserve.</li>
        <li><strong>Reservations:</strong> <a href="reservations.php">View or cancel</a> your bookings.</li>
        <li><strong>Check-in / Check-out:</strong> 2:00 PM / 12:00 PM.</li>
        <li><strong>Cancellation:</strong> Cancel anytime before check-in.</li>
        <li><strong>Special Requests:</strong> Add during booking or via <a href="contactus.php">Contact Us</a>.</li>
        <li><strong>Need help?</strong> Call reception or contact support.</li>
      </ul>
      <p style="font-size:13px;color:#777;margin-top:10px;">Tip: Your latest booking will appear below.</p>
    </div>
  </div>

  <!-- Recent Reservation -->
  <?php if ($recent_res): ?>
  <div class="panel" style="margin-top:25px;">
    <h3>Recent Reservation</h3>
    <p><strong>Room:</strong> <?= htmlspecialchars($recent_res['room_number'] ?? 'N/A'); ?></p>
    <p><strong>Check-in:</strong> <?= htmlspecialchars($recent_res['checkin'] ?? 'N/A'); ?></p>
    <p><strong>Check-out:</strong> <?= htmlspecialchars($recent_res['checkout'] ?? 'N/A'); ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($recent_res['status'] ?? 'N/A'); ?></p>
    <p><strong>Payment:</strong> <?= htmlspecialchars($recent_res['payment_method'] ?? 'N/A'); ?> — ₹<?= number_format($recent_res['payment_amount'] ?? 0, 2); ?>
      (<strong><?= htmlspecialchars($recent_res['payment_status'] ?? 'N/A'); ?></strong>)
    </p>
  </div>
  <?php endif; ?>

  <!-- Profile Info -->
  <div class="panel" style="margin-top:25px;">
    <h3>Your Profile</h3>
    <p><strong>Mobile:</strong> <?= htmlspecialchars($profile['phone'] ?? $user['phone'] ?? 'N/A'); ?></p>
    <p><strong>Aadhar/ID:</strong> <?= htmlspecialchars($profile['adhar'] ?? 'N/A'); ?></p>
    <p><strong>Gender:</strong> <?= htmlspecialchars(ucfirst($profile['gender'] ?? 'N/A')); ?></p>
    <p><strong>Blood Group:</strong> <?= htmlspecialchars($profile['blood_group'] ?? 'N/A'); ?></p>
  </div>

</div>

</body>
</html>
