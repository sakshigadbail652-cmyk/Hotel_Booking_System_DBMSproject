<?php
require_once __DIR__ . '/db.php';

// Only logged in users with role 'user' can book
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: index.php');
    exit;
}

function is_ajax_request(){
    return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || (isset($_POST['ajax']) && $_POST['ajax'] == '1');
}

// Helper to set flash message and redirect or return JSON for AJAX
function flash_and_redirect($msg, $to = 'book_room.php'){
    if (is_ajax_request()){
        header('Content-Type: application/json');
        echo json_encode(['success'=>false,'message'=>$msg]);
        exit;
    }
    $_SESSION['flash'] = $msg;
    header('Location: ' . $to);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_and_redirect('Invalid request method.');
}

$user_id = $_SESSION['user']['id'];
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$room_type = trim($_POST['room_type'] ?? '');
$guests = intval($_POST['guests'] ?? 0);
$requests = trim($_POST['requests'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? 'pay_at_hotel');
$payment_amount = floatval($_POST['payment_amount'] ?? 0.00);

// Basic validation
if (empty($checkin) || empty($checkout) || empty($room_type)) {
    flash_and_redirect('Please provide check-in, check-out and room type.');
}

if ($checkin >= $checkout) {
    flash_and_redirect('Check-out date must be after check-in date.');
}

// Ensure a notes column exists so we can save special requests (low-risk schema change)
$colCheck = $mysqli->query("SHOW COLUMNS FROM reservations LIKE 'notes'");
if ($colCheck && $colCheck->num_rows === 0) {
    $mysqli->query("ALTER TABLE reservations ADD COLUMN notes TEXT DEFAULT NULL");
}

// ensure payment columns exist (should be added in db.php but double-check)
$payCheck = $mysqli->query("SHOW COLUMNS FROM reservations LIKE 'payment_method'");
if ($payCheck && $payCheck->num_rows === 0) {
    $mysqli->query("ALTER TABLE reservations ADD COLUMN payment_method VARCHAR(60) DEFAULT NULL, ADD COLUMN payment_amount DECIMAL(10,2) DEFAULT 0.00, ADD COLUMN payment_status ENUM('pending','paid','failed') DEFAULT 'pending'");
}

// Find an available room of the requested type for the given date range
$sql = "SELECT id FROM rooms WHERE type = ? AND id NOT IN (SELECT room_id FROM reservations WHERE status IN ('booked','checked_in') AND NOT (checkout <= ? OR checkin >= ?)) LIMIT 1";
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    flash_and_redirect('Database error (prepare failed).');
}
$stmt->bind_param('sss', $room_type, $checkin, $checkout);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;

if (!$row) {
    flash_and_redirect('No available rooms of the selected type for the chosen dates.', 'book_room.php');
}

$room_id = intval($row['id']);

// fetch room number for friendly messaging
$rnum = '';
$rnumStmt = $mysqli->prepare('SELECT number FROM rooms WHERE id = ? LIMIT 1');
if ($rnumStmt) {
    $rnumStmt->bind_param('i', $room_id);
    $rnumStmt->execute();
    $rr = $rnumStmt->get_result()->fetch_assoc();
    $rnum = $rr ? $rr['number'] : '';
    $rnumStmt->close();
}

// Insert reservation
// set payment status to 'pending' for online payments so return endpoint updates it
$payment_status = 'pending';

$ins = $mysqli->prepare('INSERT INTO reservations (user_id, room_id, checkin, checkout, notes, payment_method, payment_amount, payment_status) VALUES (?,?,?,?,?,?,?,?)');
if (!$ins) {
    flash_and_redirect('Database error (insert prepare failed).');
}
// bind in correct column order: user_id, room_id, checkin, checkout, notes, payment_method, payment_amount, payment_status
$ins->bind_param('iissssds', $user_id, $room_id, $checkin, $checkout, $requests, $payment_method, $payment_amount, $payment_status);
if ($ins->execute()) {
    // mark room as occupied to keep room counts accurate
    $update = $mysqli->prepare('UPDATE rooms SET status = ? WHERE id = ?');
    if ($update) {
        $s = 'occupied';
        $update->bind_param('si', $s, $room_id);
        $update->execute();
        $update->close();
    }
    // include room number and dates in flash message so it appears on dashboard
    $roomLabel = $rnum !== '' ? ('Room ' . htmlspecialchars($rnum)) : 'Room';

    // get inserted reservation id
    $rid = $ins->insert_id;

    // mark room as occupied to keep room counts accurate
    $update = $mysqli->prepare('UPDATE rooms SET status = ? WHERE id = ?');
    if ($update) {
        $s = 'occupied';
        $update->bind_param('si', $s, $room_id);
        $update->execute();
        $update->close();
    }

    // compute fresh vacancy counts to return to client
    $vac_tot = 0;
    $vac_q = $mysqli->query("SELECT COUNT(*) as cnt FROM rooms WHERE status='available'");
    if ($vac_q) { $vr = $vac_q->fetch_assoc(); $vac_tot = intval($vr['cnt']); }
    $type_counts = [];
    $type_q = $mysqli->query("SELECT type, COUNT(*) as cnt FROM rooms WHERE status='available' GROUP BY type");
    if ($type_q) {
        while ($tr = $type_q->fetch_assoc()){
            $type_counts[$tr['type']] = intval($tr['cnt']);
        }
    }

    // If AJAX request, return JSON with details; for online payment return redirect URL
    if (is_ajax_request()){
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        if ($payment_method === 'pay_online' && $payment_amount > 0) {
            // redirect client to the simulator
            $sim = $base . '/pay_simulator.php?rid=' . intval($rid) . '&amt=' . urlencode(number_format($payment_amount,2,'.',''));
            header('Content-Type: application/json');
            echo json_encode(['success'=>true,'message'=>'Redirecting to payment gateway...','redirect'=>$sim]);
            exit;
        }

        // otherwise return success and updated vacancy info and a next URL (dashboard)
        $next = $base . '/customer_dashboard.php';
        header('Content-Type: application/json');
        echo json_encode(['success'=>true,'message'=>'Reservation created successfully! ' . $roomLabel . ' (' . htmlspecialchars($checkin) . ' → ' . htmlspecialchars($checkout) . ')','vacant_total'=>$vac_tot,'type_counts'=>$type_counts,'next'=>$next]);
        exit;
    }

    // non-AJAX path: behave as before
    $_SESSION['flash'] = '✅ Reservation created successfully! ' . $roomLabel . ' (' . htmlspecialchars($checkin) . ' → ' . htmlspecialchars($checkout) . ')';
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    header('Location: ' . $base . '/customer_dashboard.php');
    exit;
} else {
    flash_and_redirect('Failed to create reservation.');
}

?>
