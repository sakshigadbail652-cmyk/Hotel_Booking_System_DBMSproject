<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid');
}

$rid = intval($_POST['rid'] ?? 0);
$amt = floatval($_POST['amt'] ?? 0.00);
if (!$rid || $amt <= 0) { die('Invalid payment data'); }

// mark reservation paid and fetch details for confirmation
$stmt = $mysqli->prepare('UPDATE reservations SET payment_status=?, payment_amount=? WHERE id=?');
if ($stmt) {
        $s = 'paid';
        $stmt->bind_param('sdi', $s, $amt, $rid);
        $stmt->execute();
        $stmt->close();
}

$stmt2 = $mysqli->prepare('SELECT r.id, r.checkin, r.checkout, r.payment_amount, r.payment_status, rm.number AS room_number, rm.type AS room_type FROM reservations r LEFT JOIN rooms rm ON r.room_id = rm.id WHERE r.id = ? LIMIT 1');
$details = null;
if ($stmt2) {
        $stmt2->bind_param('i', $rid);
        $stmt2->execute();
        $res = $stmt2->get_result();
        $details = $res->fetch_assoc();
        $stmt2->close();
}

// render a friendly confirmation page
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Successful</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;background:#f6f7fb;padding:30px}
        .card{max-width:720px;margin:30px auto;padding:28px;background:#fff;border-radius:12px;box-shadow:0 8px 30px rgba(12,20,30,0.08);}
        h1{color:#16a085;margin-bottom:6px}
        p.lead{color:#333;margin-bottom:18px}
        .meta{background:#f1f7f6;border-radius:8px;padding:12px;margin-top:12px}
        .btn{display:inline-block;margin-top:18px;padding:10px 14px;background:#16a085;color:#fff;border-radius:8px;text-decoration:none}
    </style>
</head>
<body>
    <div class="card">
        <h1>Thank you — payment received</h1>
        <p class="lead">Your payment has been processed and your room is now booked.</p>
        <?php if ($details): ?>
            <div class="meta">
                <strong>Reservation ID:</strong> <?php echo htmlspecialchars($details['id']); ?><br>
                <strong>Room:</strong> <?php echo htmlspecialchars($details['room_number'] ?? 'N/A'); ?> (<?php echo htmlspecialchars($details['room_type'] ?? ''); ?>)<br>
                <strong>Check-in:</strong> <?php echo htmlspecialchars($details['checkin']); ?> &nbsp; <strong>Check-out:</strong> <?php echo htmlspecialchars($details['checkout']); ?><br>
                <strong>Amount:</strong> ₹ <?php echo number_format($details['payment_amount'],2); ?> &nbsp; <strong>Status:</strong> <?php echo htmlspecialchars($details['payment_status']); ?>
            </div>
        <?php else: ?>
            <p>Reservation details could not be loaded. You can check your reservations in the dashboard.</p>
        <?php endif; ?>

            <?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); ?>
            <a class="btn" href="<?php echo htmlspecialchars($base . '/customer_dashboard.php'); ?>">Go to Dashboard</a>
            <a class="btn" style="background:#2d3748;margin-left:10px" href="<?php echo htmlspecialchars($base . '/reservations.php'); ?>">View Reservations</a>
            <script>
                // Auto-redirect to the dashboard after 5 seconds
                setTimeout(function(){
                    window.location.href = <?php echo json_encode($base . '/customer_dashboard.php'); ?>;
                }, 5000);
            </script>
    </div>
</body>
</html>
<?php
// set a flash as well
$_SESSION['flash'] = 'Payment successful. Thank you!';
exit;
