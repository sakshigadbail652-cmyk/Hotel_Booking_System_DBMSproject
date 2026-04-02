<?php
require_once 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

// Fetch vacancy data: total vacant rooms and vacant rooms grouped by type
$vacant_total = 0;
$vacant_types = [];
$vac_q = $mysqli->query("SELECT COUNT(*) as cnt FROM rooms WHERE status='available'");
if ($vac_q) {
    $vac_row = $vac_q->fetch_assoc();
    $vacant_total = intval($vac_row['cnt']);
}
$type_q = $mysqli->query("SELECT type, COUNT(*) as cnt FROM rooms WHERE status='available' GROUP BY type");
if ($type_q) {
    while ($r = $type_q->fetch_assoc()) {
        $vacant_types[$r['type']] = intval($r['cnt']);
    }
}

// Get list of known room types from DB (fallback to hardcoded list if none present)
$types = [];
$tr = $mysqli->query('SELECT DISTINCT type FROM rooms');
if ($tr) {
    $types = array_column($tr->fetch_all(MYSQLI_ASSOC), 'type');
}
if (empty($types)) {
    $types = ['Deluxe Room','Executive Suite','Presidential Suite','Family Room'];
}

// get a price sample per type (use MIN price for that type)
$prices = [];
$pq = $mysqli->query("SELECT type, MIN(price) AS price FROM rooms GROUP BY type");
if ($pq) {
    while ($r = $pq->fetch_assoc()) { $prices[$r['type']] = floatval($r['price']); }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Room - Hotel Vidarbha Heritage</title>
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
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: var(--secondary-color);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
        }

        h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        /* Booking Form */
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
        }

        input, select, textarea {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: var(--border-radius);
            width: 100%;
            font-size: 15px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 5px rgba(0,166,125,0.4);
        }

        button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        button:hover {
            background-color: #008b69;
        }

        /* Image Slider */
        .slider {
            width: 100%;
            height: 350px;
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }

        .slider img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            animation: slide 12s infinite;
        }

        @keyframes slide {
            0% { transform: translateX(0); }
            33% { transform: translateX(-100%); }
            66% { transform: translateX(-200%); }
            100% { transform: translateX(0); }
        }

        .slider-inner {
            display: flex;
            width: 300%;
        }
    </style>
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

<?php if (!empty($_SESSION['flash'])): ?>
    <div style="max-width:900px;margin:18px auto;padding:12px;border-radius:8px;background:#e8f5e9;color:#1b5e20;font-weight:600;text-align:center;">
        <?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
    </div>
<?php endif; ?>

<!-- Main Content -->
<div class="container">
    <div class="slider">
        <div class="slider-inner">
            <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32" alt="Luxury Room">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?" alt="Hotel Lobby">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb" alt="Swimming Pool">
        </div>
    </div>

    <h2>Book Your Stay</h2>
    <p id="vacantDisplay" style="text-align:center; color:#00796b; font-weight:600; margin-bottom:12px;">Total vacant rooms: <?php echo $vacant_total; ?></p>
    <form id="bookingForm" action="book_room_action.php" method="POST">
        <div>
            <label for="checkin">Check-In Date</label>
            <input type="date" id="checkin" name="checkin" required>
        </div>

        <div>
            <label for="checkout">Check-Out Date</label>
            <input type="date" id="checkout" name="checkout" required>
        </div>

        <div>
            <label for="room_type">Room Type</label>
            <select id="room_type" name="room_type" required>
                <option value="">-- Select Room Type --</option>
                <?php foreach ($types as $t): 
                    $count = isset($vacant_types[$t]) ? $vacant_types[$t] : 0;
                    $label = htmlspecialchars($t) . ' (' . $count . ' available)';
                ?>
                    <option value="<?php echo htmlspecialchars($t); ?>"><?php echo $label; ?></option>
                <?php endforeach; ?>
            </select>
            <div id="type-price" style="margin-top:8px;color:#555;font-weight:600;">Price: <span id="price-val">-</span></div>
        </div>

        <div>
            <label for="guests">Number of Guests</label>
            <input type="number" id="guests" name="guests" min="1" max="6" required>
        </div>

        <div>
            <label for="requests">Special Requests</label>
            <textarea id="requests" name="requests" rows="3" placeholder="Any special requirements..."></textarea>
        </div>

        <div>
            <label for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method" required>
                <option value="pay_at_hotel">Pay at Hotel</option>
                <option value="pay_online">Pay Online</option>
            </select>
        </div>

        <input type="hidden" name="payment_amount" id="payment_amount" value="0.00">

        <button type="submit">Book Now</button>
    </form>
</div>

<script>
    // prices map from PHP
    const prices = <?php echo json_encode($prices); ?>;
    const typeSel = document.getElementById('room_type');
    const priceVal = document.getElementById('price-val');
    const paymentAmount = document.getElementById('payment_amount');

    function updatePrice(){
        const t = typeSel.value;
        const p = (prices[t] !== undefined) ? parseFloat(prices[t]).toFixed(2) : '-';
        priceVal.textContent = p === '-' ? '-' : '₹ ' + p;
        paymentAmount.value = (p === '-') ? '0.00' : p;
    }

    typeSel.addEventListener('change', updatePrice);
    // init
    updatePrice();
    
        // --- AJAX submit and UI update ---
        const bookingForm = document.getElementById('bookingForm');
        const modalHtml = `
            <div id="bookingModal" style="position:fixed;left:0;top:0;width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.35);z-index:9999">
                <div style="background:#fff;padding:20px;border-radius:10px;max-width:480px;width:90%;text-align:center;box-shadow:0 6px 22px rgba(0,0,0,0.2)">
                    <h3 id="modalTitle">Processing...</h3>
                    <p id="modalMessage">Please wait</p>
                    <div style="margin-top:12px"><a id="modalPrimary" href="#" style="display:inline-block;padding:8px 12px;background:#00a67d;color:#fff;border-radius:8px;text-decoration:none">OK</a>
                    <a id="modalSecondary" href="#" style="display:inline-block;padding:8px 12px;background:#2d3748;color:#fff;border-radius:8px;text-decoration:none;margin-left:8px">Close</a></div>
                </div>
            </div>
        `;

        function showModal(title, message, primaryHref){
            let div = document.createElement('div');
            div.innerHTML = modalHtml;
            document.body.appendChild(div);
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalMessage').textContent = message;
            const primary = document.getElementById('modalPrimary');
            const secondary = document.getElementById('modalSecondary');
            if (primaryHref) {
                primary.href = primaryHref;
                primary.style.display = 'inline-block';
            } else { primary.style.display = 'none'; }
            secondary.addEventListener('click', function(e){ e.preventDefault(); div.remove(); });
            return div;
        }

        bookingForm.addEventListener('submit', function(e){
            e.preventDefault();
            const formData = new FormData(bookingForm);
            // indicate AJAX
            formData.append('ajax','1');
            // disable submit
            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            const waiting = showModal('Please wait', 'Creating your reservation...');

            fetch(bookingForm.action, { method: 'POST', body: formData, credentials: 'same-origin' })
                .then(r => r.json())
                .then(data => {
                    waiting.remove();
                    submitBtn.disabled = false;
                    if (!data || !data.success) {
                        showModal('Error', data && data.message ? data.message : 'Unknown error occurred');
                        return;
                    }
                    // If redirect URL provided (payment simulator), go there
                    if (data.redirect) {
                        // show redirect modal then navigate
                        const m = showModal('Redirecting', 'Opening payment gateway...');
                        setTimeout(function(){ window.location.href = data.redirect; }, 800);
                        return;
                    }
                    // success without redirect: update vacancy and show success modal
                    if (data.vacant_total !== undefined) {
                        document.getElementById('vacantDisplay').textContent = 'Total vacant rooms: ' + data.vacant_total;
                        // update type options counts
                        if (data.type_counts) {
                            const sel = document.getElementById('room_type');
                            for (let i=0;i<sel.options.length;i++){
                                const opt = sel.options[i];
                                const type = opt.value;
                                if (!type) continue;
                                const cnt = data.type_counts[type] !== undefined ? data.type_counts[type] : 0;
                                opt.text = type + ' (' + cnt + ' available)';
                            }
                        }
                    }

                    const modal = showModal('Reservation Confirmed', data.message || 'Reservation created successfully', data.next || null);
                    // if next provided, clicking primary will go there; close will just remove
                })
                .catch(err => {
                    waiting.remove();
                    submitBtn.disabled = false;
                    showModal('Network error', 'Could not reach server. Please try again.');
                    console.error(err);
                });
        });
</script>

</body>
</html>
