<?php
require_once 'db.php';

// Simple simulator: receive reservation_id and amount, show a fake payment form.
$reservation_id = intval($_GET['rid'] ?? 0);
$amount = floatval($_GET['amt'] ?? 0.00);
if (!$reservation_id || $amount <= 0) {
    echo 'Invalid payment request.'; exit;
}

// Render a simple pay button that posts to return handler
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Pay - Simulator</title></head>
<body style="font-family:Arial; padding:30px;">
  <h2>Simulated Payment</h2>
  <p>Reservation: <?php echo htmlspecialchars($reservation_id); ?></p>
  <p>Amount: ₹ <?php echo number_format($amount,2); ?></p>
  <form method="post" action="payment_return.php">
    <input type="hidden" name="rid" value="<?php echo $reservation_id;?>">
    <input type="hidden" name="amt" value="<?php echo $amount;?>">
    <button type="submit" style="padding:10px 16px;background:#16a085;color:#fff;border:none;border-radius:6px">Pay Now (simulate)</button>
  </form>

  <p style="margin-top:12px; font-size:13px; color:#666">This page simulates a payment gateway. In production integrate a real gateway and use webhooks.</p>
</body>
</html>
