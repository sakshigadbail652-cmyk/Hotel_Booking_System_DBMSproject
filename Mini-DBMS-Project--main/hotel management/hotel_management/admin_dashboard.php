<?php
require_once __DIR__ . '/includes/header.php';

if (!is_admin()){
  $_SESSION['flash'] = 'Please login as admin to access that page.';
  header('Location: login.php');
  exit;
}

?>
<h2 style="margin-top:10px">Admin Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['user']['name'] ?? $_SESSION['user']['email']); ?>.</p>
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px">
  <a href="dashboard.php" style="padding:10px 12px;background:#f1c40f;color:#111;border-radius:8px;text-decoration:none">Main Dashboard</a>
  <a href="employees.php" style="padding:10px 12px;background:#e2e8f0;color:#111;border-radius:8px;text-decoration:none">Employees</a>
  <a href="rooms.php" style="padding:10px 12px;background:#e2e8f0;color:#111;border-radius:8px;text-decoration:none">Rooms</a>
  <a href="reservations.php" style="padding:10px 12px;background:#e2e8f0;color:#111;border-radius:8px;text-decoration:none">Reservations</a>
</div>

<?php
// include footer if exists
$footerPath = __DIR__ . '/includes/footer.php';
if (file_exists($footerPath)) include $footerPath;
?>