<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$msg='';

// ensure column exists
$check = $mysqli->query("SHOW COLUMNS FROM reservations LIKE 'customer_tc'");
if ($check && $check->num_rows === 0) {
    $mysqli->query("ALTER TABLE reservations ADD COLUMN customer_tc VARCHAR(120) DEFAULT NULL");
}

// create reservation
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='book'){
    $user_id = $_SESSION['user']['id'];
    $room_id = intval($_POST['room_id']);
    $checkin = $_POST['checkin']; 
    $checkout = $_POST['checkout'];
    $customer_tc = trim($_POST['customer_tc'] ?? '');

    $stmt = db_prepare_and_execute(
        'SELECT COUNT(*) AS c FROM reservations WHERE room_id=? AND status IN ("booked","checked_in") AND NOT (checkout <= ? OR checkin >= ?)',
        'iss',[$room_id,$checkin,$checkout]
    );
    $c = 0; if ($stmt){ $res=$stmt->get_result()->fetch_assoc(); $c=$res['c']; }

    if ($c==0){
        db_prepare_and_execute('INSERT INTO reservations (user_id,room_id,checkin,checkout,customer_tc) VALUES (?,?,?,?,?)','iisss',[$user_id,$room_id,$checkin,$checkout,$customer_tc]);
        $msg = '✅ Reservation successfully created!';
    } else { $msg = '⚠️ Room not available for selected dates.'; }
}

// cancel booking
if (isset($_GET['cancel'])){
    $id = intval($_GET['cancel']);
    db_prepare_and_execute('UPDATE reservations SET status=? WHERE id=?','si',['cancelled',$id]);
    header('Location: reservations.php');exit;
}

// simulate refund
if (isset($_GET['refund'])){
  $id = intval($_GET['refund']);
  // fetch payment amount
  $r = $mysqli->prepare('SELECT payment_amount FROM reservations WHERE id=? LIMIT 1');
  $r->bind_param('i',$id); $r->execute(); $resr = $r->get_result()->fetch_assoc(); $r->close();
  $amt = $resr? floatval($resr['payment_amount']) : 0.00;
  if ($amt > 0) {
    db_prepare_and_execute('UPDATE reservations SET payment_status=?, refund_amount=? WHERE id=?','sdi',['refunded',$amt,$id]);
  }
  header('Location: reservations.php');exit;
}

// room types
$typesRes = $mysqli->query("SELECT DISTINCT type FROM rooms ORDER BY type ASC");
$room_types = $typesRes ? array_column($typesRes->fetch_all(MYSQLI_ASSOC), 'type') : [];

// filters
$customer_tc = $_GET['customer_tc'] ?? '';
$room_type = $_GET['room_type'] ?? '';
$checkin = $_GET['checkin'] ?? date('Y-m-d');
$checkout = $_GET['checkout'] ?? date('Y-m-d', strtotime('+1 day'));

$params = [];
$sql = "SELECT * FROM rooms WHERE 1=1";
if ($room_type !== '') { $sql .= " AND type = ?"; $params[] = $room_type; }
$sql .= " AND id NOT IN (SELECT room_id FROM reservations WHERE status IN ('booked','checked_in') AND NOT (checkout <= ? OR checkin >= ?))";
$params[] = $checkin; $params[] = $checkout;

$typestr = str_repeat('s', count($params));
$avail_stmt = $mysqli->prepare($sql);
if ($avail_stmt) {
    if ($typestr !== '') $avail_stmt->bind_param($typestr, ...$params);
    $avail_stmt->execute();
    $avail = $avail_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else { $avail = []; }

$res = $mysqli->query('SELECT r.*, u.name AS user_name, rm.number AS room_number FROM reservations r 
LEFT JOIN users u ON r.user_id=u.id 
LEFT JOIN rooms rm ON r.room_id=rm.id 
ORDER BY r.id DESC');
$reservations = $res? $res->fetch_all(MYSQLI_ASSOC):[];
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<style>
body {
    background: linear-gradient(135deg, #e0f7fa, #b2ebf2, #80deea);
    font-family: 'Poppins', sans-serif;
    color: #333;
}
.card {
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    border-radius: 12px;
    padding: 20px;
    margin: 30px auto;
    max-width: 1200px;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.2);
}
h2,h3 {
    color: #16a085;
}
.table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}
.table th {
    background-color: #16a085;
    color: #fff;
    text-transform: uppercase;
    padding: 10px;
}
.table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}
.table tr:nth-child(even) { background: #f7f9f9; }
.table tr:hover { background: #e0f7fa; }
.btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}
.btn.green { background: #16a085; }
.btn.red { background: #e74c3c; }
.btn.green:hover { background: #138a72; }
.btn.red:hover { background: #c0392b; }
input, select { width:100%; padding:7px; border:1px solid #ccc; border-radius:6px; margin-bottom:10px; }
</style>

<div class="card">
  <h2 style="text-align:center;">🛎️ Reservations Management</h2>
  <?php if($msg): ?>
    <div class="notice" style="background:#e0f7fa;border-left:4px solid #16a085;padding:10px;margin-bottom:10px;border-radius:6px;">
        <?php echo htmlspecialchars($msg); ?>
    </div>
  <?php endif; ?>

  <!-- Filters -->
  <form method="get" style="display:flex; gap:15px; flex-wrap:wrap; margin-bottom:20px;">
    <div style="flex:1; min-width:180px;">
      <label>Customer TC No:</label>
      <input name="customer_tc" value="<?php echo htmlspecialchars($customer_tc); ?>" placeholder="Enter TC number">
    </div>
    <div style="flex:1; min-width:160px;">
      <label>Room Type:</label>
      <select name="room_type">
        <option value="">All Types</option>
        <?php foreach($room_types as $t): ?>
          <option value="<?php echo htmlspecialchars($t); ?>" <?php echo $room_type===$t?'selected':''; ?>>
            <?php echo htmlspecialchars($t); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label>Check-in:</label>
      <input type="date" name="checkin" value="<?php echo htmlspecialchars($checkin); ?>">
    </div>
    <div>
      <label>Check-out:</label>
      <input type="date" name="checkout" value="<?php echo htmlspecialchars($checkout); ?>">
    </div>
    <div style="align-self:end">
      <button class="btn green" type="submit">Search</button>
    </div>
  </form>

  <!-- Available Rooms -->
  <h3 style="text-align:center; margin-bottom:15px;">Available Rooms</h3>
  <div style="display:flex; flex-wrap:wrap; gap:12px; justify-content:center;">
    <?php if(empty($avail)): ?>
      <div style="color:#888;">No rooms available for these dates.</div>
    <?php else: ?>
      <?php foreach($avail as $rm): ?>
        <form method="post" style="width:65px;">
          <input type="hidden" name="action" value="book">
          <input type="hidden" name="room_id" value="<?php echo $rm['id']; ?>">
          <input type="hidden" name="checkin" value="<?php echo htmlspecialchars($checkin); ?>">
          <input type="hidden" name="checkout" value="<?php echo htmlspecialchars($checkout); ?>">
          <input type="hidden" name="customer_tc" value="<?php echo htmlspecialchars($customer_tc); ?>">
          <button title="Book Room <?php echo htmlspecialchars($rm['number']); ?>" 
            style="width:65px;height:65px;background:#16a085;color:white;font-weight:bold;border-radius:10px;box-shadow:0 3px 8px rgba(0,0,0,0.1);">
            <?php echo htmlspecialchars($rm['number']); ?>
          </button>
        </form>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Reservations Table -->
  <table class="table" style="margin-top:25px;">
    <thead>
      <tr>
        <th>User</th>
        <th>Room</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Status</th>
        <th>Payment</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($reservations as $r): ?>
        <tr>
            <td><?php echo htmlspecialchars($r['user_name']); ?></td>
            <td><?php echo htmlspecialchars($r['room_number']); ?></td>
            <td><?php echo htmlspecialchars($r['checkin']); ?></td>
            <td><?php echo htmlspecialchars($r['checkout']); ?></td>
            <td><?php echo htmlspecialchars($r['status']); ?></td>
            <td><?php echo htmlspecialchars($r['payment_method'] ?? 'N/A'); ?><br><small>₹ <?php echo number_format($r['payment_amount'] ?? 0,2); ?></small><br>
              <strong style="color:<?php echo ($r['payment_status'] ?? '')==='paid' ? '#1b5e20' : '#b45f06'; ?>"><?php echo htmlspecialchars($r['payment_status'] ?? 'N/A'); ?></strong>
            </td>
            <td>
              <?php if($r['status']!=='cancelled'): ?>
                <a class="btn red" href="?cancel=<?php echo $r['id']; ?>" onclick="return confirm('Cancel this reservation?')">Cancel</a>
                <?php if(($r['payment_status'] ?? '') === 'paid'): ?>
                  <a class="btn blue" href="?refund=<?php echo $r['id']; ?>" onclick="return confirm('Issue refund for this reservation?')">Refund</a>
                <?php endif; ?>
              <?php else: ?>
                <span style="color:#888;">Cancelled</span>
              <?php endif; ?>
            </td>
          </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
