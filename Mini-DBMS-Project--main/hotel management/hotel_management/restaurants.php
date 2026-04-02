<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

// Ensure restaurants table exists
$mysqli->query("CREATE TABLE IF NOT EXISTS restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200),
    open_time VARCHAR(10),
    close_time VARCHAR(10),
    details TEXT,
    table_count INT DEFAULT 0
)");

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $open = trim($_POST['open_time'] ?? '');
    $close = trim($_POST['close_time'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $count = intval($_POST['table_count'] ?? 0);

    if ($name === '') $errors[] = "Restaurant name is required.";

    if (empty($errors)) {
        if ($action === 'add') {
            $stmt = $mysqli->prepare("INSERT INTO restaurants (name, open_time, close_time, details, table_count) VALUES (?,?,?,?,?)");
            $stmt->bind_param('ssssi', $name, $open, $close, $details, $count);
            $stmt->execute();
            $stmt->close();
            $success = "Restaurant added successfully.";
        } elseif ($action === 'update' && $id > 0) {
            $stmt = $mysqli->prepare("UPDATE restaurants SET name=?, open_time=?, close_time=?, details=?, table_count=? WHERE id=?");
            $stmt->bind_param('ssssii', $name, $open, $close, $details, $count, $id);
            $stmt->execute();
            $stmt->close();
            $success = "Restaurant updated successfully.";
        }
    }
}

if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $mysqli->query("DELETE FROM restaurants WHERE id=$del_id");
    header('Location: restaurants.php'); exit;
}

$rows = [];
$r = $mysqli->query("SELECT * FROM restaurants ORDER BY id ASC");
if ($r) $rows = $r->fetch_all(MYSQLI_ASSOC);

$edit = null;
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $stmt = $mysqli->prepare("SELECT * FROM restaurants WHERE id=? LIMIT 1");
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<style>
body {
 background: linear-gradient(135deg, #e0f7fa, #b2ebf2, #80deea);
    font-family: 'Poppins', sans-serif;
    color: #333;
}

/* Card container background */
.card {
  background: #ffffff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  margin-top: 20px;
}

/* Table design */
.table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  font-size: 14px;
}

.table th, .table td {
  border: 1px solid #e0e0e0;
  padding: 8px 10px;
  vertical-align: middle;
}

.table th {
  background: #f8f9fa;
  font-weight: 600;
  text-align: left;
}

.table tr:hover {
  background: #eef6ff;
}

/* Details column wider */
.table td:nth-child(4) {
  width: 45%;
  word-wrap: break-word;
}

/* Buttons */
.btn {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 4px;
  font-size: 13px;
  text-decoration: none;
  color: white;
}

.btn.blue { background: #007bff; }
.btn.red { background: #dc3545; }

.btn.blue:hover { background: #0056b3; }
.btn.red:hover { background: #b02a37; }

/* Notices */
.notice {
  background: #d1e7dd;
  border-left: 4px solid #0f5132;
  color: #0f5132;
  padding: 8px;
  margin-bottom: 10px;
  border-radius: 4px;
}

/* Form area */
#formDiv {
  background: #f8f9fa;
  padding: 15px;
  border-radius: 8px;
  margin-top: 15px;
}

form input, form textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
}

textarea[name="details"] {
  min-height: 100px;
  resize: vertical;
}


</style>

<div class="card">
  <h2>Restaurants</h2>

  <?php if ($success): ?>
    <div class="notice"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="notice" style="background:#fdecea;border-left-color:#c0392b;color:#7a2118">
      <?php foreach($errors as $err) echo '<div>'.htmlspecialchars($err).'</div>'; ?>
    </div>
  <?php endif; ?>

  <div style="margin-bottom:12px; overflow-x:auto;">
    <table class="table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Open Time</th>
          <th>Close Time</th>
          <th>Details</th>
          <th>Table Count</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $row): ?>
          <tr style="height:38px;">
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['open_time']); ?></td>
            <td><?php echo htmlspecialchars($row['close_time']); ?></td>
            <td><?php echo htmlspecialchars($row['details']); ?></td>
            <td><?php echo intval($row['table_count']); ?></td>
            <td>
              <a class="btn blue" href="?edit=<?php echo $row['id']; ?>">✎</a>
              <a class="btn red" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">✖</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <a class="btn blue" id="showAddBtn">+ <?php echo $edit ? "Edit Restaurant" : "Add Restaurant"; ?></a>

  <div id="formDiv" style="display:<?php echo $edit ? 'block' : 'none'; ?>;">
    <form method="post">
      <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
      <?php if($edit): ?>
        <input type="hidden" name="id" value="<?php echo intval($edit['id']); ?>">
      <?php endif; ?>
      <ul style="list-style:none; padding:0;">
        <li>
          <label>Name</label>
          <input type="text" name="name" value="<?php echo $edit ? htmlspecialchars($edit['name']) : ''; ?>">
        </li>
        <li>
          <label>Open Time</label>
          <input type="text" name="open_time" placeholder="06:30" value="<?php echo $edit ? htmlspecialchars($edit['open_time']) : ''; ?>">
        </li>
        <li>
          <label>Close Time</label>
          <input type="text" name="close_time" placeholder="22:00" value="<?php echo $edit ? htmlspecialchars($edit['close_time']) : ''; ?>">
        </li>
        <li>
          <label>Details</label>
          <textarea name="details"><?php echo $edit ? htmlspecialchars($edit['details']) : ''; ?></textarea>
        </li>
        <li>
          <label>Table Count</label>
          <input type="number" name="table_count" value="<?php echo $edit ? intval($edit['table_count']) : '0'; ?>">
        </li>
        <li style="text-align:right;">
          <button class="btn blue" type="submit"><?php echo $edit ? "Update" : "Add"; ?></button>
        </li>
      </ul>
    </form>
  </div>
</div>

<script>
  const showBtn = document.getElementById('showAddBtn');
  const formDiv = document.getElementById('formDiv');
  if(showBtn){
    showBtn.addEventListener('click', ()=>{
      formDiv.style.display = formDiv.style.display === 'none' ? 'block' : 'none';
      if(formDiv.style.display==='block') formDiv.scrollIntoView({behavior:'smooth'});
    });
  }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
