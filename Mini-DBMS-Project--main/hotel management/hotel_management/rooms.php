<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

// --- Add Rooms (Range) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $type = trim($_POST['type'] ?? '');
    $type_other = trim($_POST['type_other'] ?? '');
    $start = intval($_POST['range_start'] ?? 0);
    $end = intval($_POST['range_end'] ?? 0);

    if ($type === '' && $type_other !== '') $type = $type_other;

    if ($type !== '' && $start > 0 && $end >= $start) {
        for ($i = $start; $i <= $end; $i++) {
            db_prepare_and_execute(
                'INSERT INTO rooms (number,type,price,status) VALUES (?,?,?,?)',
                'sdss',
                [(string)$i, $type, 0.00, 'available']
            );
        }
    }
    header('Location: rooms.php');
    exit;
}

// --- Toggle Room Status ---
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $r = $mysqli->prepare('SELECT status FROM rooms WHERE id=?');
    $r->bind_param('i', $id);
    $r->execute();
    $res = $r->get_result()->fetch_assoc();
    $r->close();
    if ($res) {
        $next = ($res['status'] === 'available') ? 'occupied' : 'available';
        db_prepare_and_execute('UPDATE rooms SET status=? WHERE id=?', 'si', [$next, $id]);
    }
    header('Location: rooms.php');
    exit;
}

// --- Fetch Rooms ---
$rooms = [];
$r = $mysqli->query('SELECT * FROM rooms ORDER BY id DESC');
if ($r) $rooms = $r->fetch_all(MYSQLI_ASSOC);

// --- Room Status Counts ---
$vacant = $occupied = $total = 0;
$vacant_q = $mysqli->query("SELECT COUNT(*) as cnt FROM rooms WHERE status='available'");
$vacant = $vacant_q ? $vacant_q->fetch_assoc()['cnt'] : 0;
$occupied_q = $mysqli->query("SELECT COUNT(*) as cnt FROM rooms WHERE status='occupied'");
$occupied = $occupied_q ? $occupied_q->fetch_assoc()['cnt'] : 0;
$total_q = $mysqli->query("SELECT COUNT(*) as cnt FROM rooms");
$total = $total_q ? $total_q->fetch_assoc()['cnt'] : 0;
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<style>
body {
    background: linear-gradient(135deg, #e0f7fa, #b2ebf2, #80deea);
    font-family: 'Poppins', sans-serif;
    color: #333;
}

h2, h4 {
    color: #004d40;
}

.card {
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    border-radius: 12px;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.2);
}

.table th {
    background-color: #009688;
    color: #fff;
    text-transform: uppercase;
}

.table tr:nth-child(even) {
    background-color: #f7f9f9;
}

.table td, .table th {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

button, .signin-btn {
    background: #009688;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    padding: 8px 14px;
    font-weight: 600;
    transition: background 0.3s ease;
}

button:hover, .signin-btn:hover {
    background: #00796b;
}

#addRoomForm {
    background: #fafafa;
}

a {
    color: #00796b;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>

<div class="card" style="padding:20px; max-width:1200px; margin:40px auto;">
    <h2 style="margin-bottom:20px; text-align:center;">🏨 Rooms Management Dashboard</h2>
    <div style="display:flex; gap:25px; flex-wrap:wrap;">

        <!-- Rooms Table -->
        <div style="flex:2; min-width:500px;">
            <table class="table card" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($room['number']); ?></td>
                            <td><?php echo htmlspecialchars($room['type']); ?></td>
                            <td><?php echo number_format($room['price'],2); ?></td>
                            <td style="font-weight:600; color:<?php echo $room['status']=='available'?'green':'red'; ?>">
                                <?php echo htmlspecialchars($room['status']); ?>
                            </td>
                            <td><a href="?toggle=<?php echo $room['id']; ?>">Toggle</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Sidebar -->
        <div style="flex:1; min-width:300px; display:flex; flex-direction:column; gap:25px;">

            <!-- Add Room Form -->
            <div class="card" style="padding:20px;">
                <h4>➕ Add New Room</h4>
                <button onclick="toggleForm()" style="width:100%; margin:10px 0;">Show/Hide Form</button>
                <div id="addRoomForm" style="display:none; border-top:1px solid #ddd; padding-top:15px;">
                    <?php
                    $types = [];
                    $tr = $mysqli->query('SELECT DISTINCT type FROM rooms'); 
                    if ($tr) $types = array_column($tr->fetch_all(MYSQLI_ASSOC), 'type');
                    ?>
                    <form method="post">
                        <input type="hidden" name="action" value="add">
                        <label>Room Type:</label>
                        <select name="type" style="width:100%; padding:6px; margin-bottom:10px;">
                            <option value="">-- Select --</option>
                            <?php foreach ($types as $t): ?>
                                <option value="<?php echo htmlspecialchars($t); ?>"><?php echo htmlspecialchars($t); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label>Or Add New Type:</label>
                        <input type="text" name="type_other" placeholder="e.g. Emperor Suite" style="width:100%; padding:6px; margin-bottom:10px;">
                        <label>Range Start:</label>
                        <input type="text" name="range_start" placeholder="e.g. 101" style="width:100%; padding:6px; margin-bottom:10px;">
                        <label>Range End:</label>
                        <input type="text" name="range_end" placeholder="e.g. 110" style="width:100%; padding:6px; margin-bottom:10px;">
                        <button class="signin-btn" type="submit" style="width:100%; margin-top:10px;">Add Room</button>
                    </form>
                </div>
            </div>

            <!-- Room Status Summary -->
            <div class="card" style="padding:20px;">
                <h4>📊 Room Status Summary</h4>
                <ul style="list-style:none; padding:0; font-size:16px;">
                    <li style="color:green;"><b>Vacant Rooms:</b> <?php echo $vacant; ?></li>
                    <li style="color:red;"><b>Occupied Rooms:</b> <?php echo $occupied; ?></li>
                    <li style="color:blue;"><b>Total Rooms:</b> <?php echo $total; ?></li>
                </ul>
                <canvas id="roomStatusChart" style="margin-top:20px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function toggleForm() {
    const form = document.getElementById("addRoomForm");
    form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
}

document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('roomStatusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Vacant', 'Occupied'],
            datasets: [{
                data: [<?php echo $vacant; ?>, <?php echo $occupied; ?>],
                backgroundColor: ['#26a69a', '#ef5350'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: ctx => ctx.label + ': ' + ctx.raw + ' rooms' } }
            }
        }
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
