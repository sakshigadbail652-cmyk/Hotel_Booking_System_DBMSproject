<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

// gather stats
$totalRooms = 0; $totalReservations = 0; $totalEmployees = 0;
$r = $mysqli->query('SELECT COUNT(*) AS c FROM rooms'); if($r) $totalRooms = $r->fetch_assoc()['c'];
$r = $mysqli->query('SELECT COUNT(*) AS c FROM reservations'); if($r) $totalReservations = $r->fetch_assoc()['c'];
$r = $mysqli->query('SELECT COUNT(*) AS c FROM employees'); if($r) $totalEmployees = $r->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Hotel Vidarbha Heritage</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
  * {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    background: linear-gradient(135deg, #16a085, #2ecc71);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    color: #333;
  }

  /* Navbar */
  .navbar {
    background: rgba(22, 160, 133, 0.9);
    color: #fff;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }
  .navbar h2 {
    font-size: 20px;
    letter-spacing: 0.5px;
  }
  .navbar a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    margin-left: 20px;
    transition: 0.3s;
  }
  .navbar a:hover {
    color: #f1c40f;
  }

  /* Main Container */
  .container {
    flex: 1;
    padding: 40px;
    background: url('https://www.transparenttextures.com/patterns/cubes.png');
    background-size: cover;
    animation: fadeIn 1s ease;
  }

  /* Dashboard Layout */
  .dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
  }

  /* Card Styles */
  .card {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    padding: 20px;
    backdrop-filter: blur(12px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
  }

  .panel-title {
    font-weight: 600;
    color: #16a085;
    margin-bottom: 15px;
    border-bottom: 2px solid #16a08520;
    padding-bottom: 6px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(150px,1fr));
    gap: 15px;
  }
  .stat-tile {
    background: linear-gradient(135deg, #e8f8f5, #d1f2eb);
    border-radius: 12px;
    padding: 12px;
    text-align: center;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
  }
  .stat-tile h2 {
    color: #16a085;
  }
  .muted {
    color: #555;
    font-size: 13px;
  }

  /* Shortcuts */
  .shortcuts {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(100px,1fr));
    gap: 12px;
  }
  .shortcut {
    background: linear-gradient(135deg, #16a085, #1abc9c);
    color: #fff;
    padding: 10px;
    border-radius: 10px;
    text-align: center;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  }
  .shortcut:hover {
    background: linear-gradient(135deg, #138f78, #149b84);
    transform: scale(1.05);
  }

  /* Footer */
  footer {
    background: rgba(22,160,133,0.9);
    color: white;
    text-align: center;
    padding: 10px 0;
    font-size: 14px;
    backdrop-filter: blur(10px);
    box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
  }

  /* Calendar */
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th, td {
    padding: 6px;
    text-align: left;
    font-size: 12px;
  }
  th {
    color: #888;
  }

  /* Animations */
  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  /* Responsive */
  @media(max-width: 900px){
    .dashboard-grid { grid-template-columns: 1fr; }
  }
</style>

</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <h2>🏨 Hotel Vidarbha Heritage</h2>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="rooms.php">Rooms</a>
      <a href="reservations.php">Reservations</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="container">
    <div class="dashboard-grid">

      <!-- Left side -->
      <div>
        <div class="card">
          <div class="panel-title">Today's Stats</div>
          <div class="stats-grid">
            <div class="stat-tile"><div class="muted">Rooms</div><h2><?= $totalRooms ?></h2></div>
            <div class="stat-tile"><div class="muted">Reservations</div><h2><?= $totalReservations ?></h2></div>
            <div class="stat-tile"><div class="muted">Employees</div><h2><?= $totalEmployees ?></h2></div>
          </div>
        </div>

        <div class="card">
          <div class="panel-title">Room Availability</div>
          <div class="calendar-panel">
            <?php
            // calendar logic
            $year = intval($_GET['year'] ?? date('Y'));
            $month = intval($_GET['month'] ?? date('n'));
            $firstOfMonth = strtotime("$year-$month-01");
            $daysInMonth = intval(date('t', $firstOfMonth));
            $startWeekday = intval(date('w', $firstOfMonth));
            $r = $mysqli->query('SELECT COUNT(*) AS c FROM rooms');
            $totalRooms = $r ? intval($r->fetch_assoc()['c']) : 0;
            $reserveStmt = $mysqli->prepare("SELECT COUNT(DISTINCT room_id) AS c FROM reservations WHERE status IN ('booked','checked_in') AND NOT (checkout <= ? OR checkin > ?)");
            echo '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">';
            echo '<div>' . date('F Y', $firstOfMonth) . '</div>';
            echo '<div>';
            $prev = date('Y-m-d', strtotime('-1 month', $firstOfMonth));
            $next = date('Y-m-d', strtotime('+1 month', $firstOfMonth));
            echo '<a href="?month=' . date('n', strtotime($prev)) . '&year=' . date('Y', strtotime($prev)) . '" class="btn small">‹</a> ';
            echo '<a href="?month=' . date('n', strtotime($next)) . '&year=' . date('Y', strtotime($next)) . '" class="btn small">›</a>';
            echo '</div></div>';

            echo '<table><thead><tr>';
            $dow = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
            foreach($dow as $d) echo '<th>' . $d . '</th>';
            echo '</tr></thead><tbody><tr>';

            for ($i=0;$i<$startWeekday;$i++) echo '<td></td>';
            for ($day=1;$day<=$daysInMonth;$day++){
              $dateStr = sprintf('%04d-%02d-%02d',$year,$month,$day);
              $reserved = 0;
              if ($reserveStmt) {
                  $reserveStmt->bind_param('ss', $dateStr, $dateStr);
                  $reserveStmt->execute();
                  $res = $reserveStmt->get_result()->fetch_assoc();
                  $reserved = $res? intval($res['c']) : 0;
              }
              $avail = max(0, $totalRooms - $reserved);
              echo '<td style="border:1px solid #eee; vertical-align:top; background:#fafafa;">';
              echo '<div style="font-size:12px;color:#999">' . $day . '</div>';
              echo '<div style="font-size:12px;color:#333;">Res: ' . $reserved . '</div>';
              echo '<div style="font-size:12px;color:#333;">Avail: ' . $avail . '</div>';
              echo '</td>';
              if ((($startWeekday + $day) % 7) === 0) echo '</tr><tr>';
            }
            echo '</tr></tbody></table>';
            ?>
          </div>
        </div>
      </div>

      <!-- Right side -->
      <div>
        <div class="card">
          <div class="panel-title">Quick Shortcuts</div>
          <div class="shortcuts">
            <div class="shortcut"><a style="color:white; text-decoration: none; " href="services.php"></a>Services</div>
            <div class="shortcut" ><a style="color:white; text-decoration: none; " href="rooms.php">Rooms</a></div>
            <div class="shortcut">Reports</div>
            <div class="shortcut">Accounting</div>
            <div class="shortcut">Customers</div>
            <div class="shortcut"><a style="color:white; text-decoration: none; " href="Employees.php">Employees</a></div>
            <div class="shortcut">System</div>
          </div>
        </div>

        <div class="card" style="margin-top:18px">
          <div class="panel-title">Hotel Income Chart</div>
          <canvas id="incomeChart" height="260"></canvas>
        </div>
      </div>
    </div>
  </div>

  <footer>
    © 2025 Hotel Vidarbha Heritage | Designed with ❤️ in Maharashtra
  </footer>

  <?php
  // Chart data
  $months = []; $counts = [];
  for ($i = 6; $i >= 0; $i--) {
      $ym = date('Y-m', strtotime("-$i months"));
      $label = date('M', strtotime("-$i months"));
      $months[] = $label;
      $stmt = $mysqli->prepare("SELECT COUNT(*) AS c FROM reservations WHERE DATE_FORMAT(checkin,'%Y-%m') = ?");
      $stmt->bind_param('s', $ym);
      $stmt->execute();
      $res = $stmt->get_result()->fetch_assoc();
      $counts[] = $res? intval($res['c']) : 0;
      $stmt->close();
  }
  ?>
  <script>
    const ctx = document.getElementById('incomeChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
          label: 'Reservations',
          data: <?= json_encode($counts) ?>,
          backgroundColor: 'rgba(22,160,133,0.2)',
          borderColor: '#16a085',
          borderWidth: 2,
          fill: true,
          tension: 0.3
        }]
      },
      options: {plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
    });
  </script>
</body>
</html>
