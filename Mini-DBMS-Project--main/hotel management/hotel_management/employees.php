<?php
require_once __DIR__ . '/includes/header.php';

// ------------------- Fetch Departments -------------------
$departments = [];
$res = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) $departments[] = $row;
}

// ------------------- Ensure Employees Columns -------------------
function ensure_employee_columns() {
    global $mysqli;
    $cols = [
        'employee_type' => "VARCHAR(120)",
        'salary' => "DECIMAL(10,2) DEFAULT 0.00",
        'hiring_date' => "DATE"
    ];
    foreach ($cols as $col => $def) {
        $check = $mysqli->query("SHOW COLUMNS FROM employees LIKE '" . $mysqli->real_escape_string($col) . "'");
        if ($check && $check->num_rows === 0) {
            $mysqli->query("ALTER TABLE employees ADD COLUMN `" . $mysqli->real_escape_string($col) . "` $def");
        }
    }
}
ensure_employee_columns();

// ------------------- Handle POST: Add / Edit -------------------
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department_id = intval($_POST['department'] ?? 0);
    $employee_type = trim($_POST['employee_type'] ?? '');
    $salary = trim($_POST['employee_salary'] ?? '0');
    $hiring_date = trim($_POST['employee_hiring_date'] ?? '');
    $name = $firstname . ' ' . $lastname;

    if ($action === 'add') {
        if ($username === '') $errors[] = 'Username is required.';
        if ($password === '') $errors[] = 'Password is required.';
        if ($firstname === '' || $lastname === '') $errors[] = 'First and last name are required.';
        if ($email === '') $errors[] = 'Email is required.';

        if (empty($errors)) {
            $stmt = $mysqli->prepare("SELECT id FROM users WHERE email=? OR name=? LIMIT 1");
            $stmt->bind_param('ss', $email, $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) $errors[] = 'A user with that email or username already exists.';
            $stmt->close();
        }

        if (empty($errors)) {
            $pw_hash = password_hash($password, PASSWORD_DEFAULT);
            $mysqli->begin_transaction();
            try {
                $stmt = $mysqli->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
                $role = 'user';
                $stmt->bind_param('ssss', $username, $email, $pw_hash, $role);
                $stmt->execute();
                $stmt->close();

                $stmt = $mysqli->prepare("INSERT INTO employees (name,email,department_id,phone,employee_type,salary,hiring_date) VALUES (?,?,?,?,?,?,?)");
                $salary_val = is_numeric($salary) ? number_format((float)$salary, 2, '.', '') : '0.00';
                $hiring_val = $hiring_date !== '' ? $hiring_date : null;
                $stmt->bind_param('ssissss', $name, $email, $department_id, $telephone, $employee_type, $salary_val, $hiring_val);
                $stmt->execute();
                $stmt->close();

                $mysqli->commit();
                $success = "Employee added successfully.";
            } catch (Exception $e) {
                $mysqli->rollback();
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }

    if ($action === 'edit' && $id > 0) {
        $stmt = $mysqli->prepare("UPDATE employees SET name=?, email=?, department_id=?, phone=?, employee_type=?, salary=?, hiring_date=? WHERE id=?");
        $stmt->bind_param('ssissssi', $name, $email, $department_id, $telephone, $employee_type, $salary, $hiring_date, $id);
        if ($stmt->execute()) $success = "Employee updated successfully.";
        else $errors[] = "Failed to update employee.";
        $stmt->close();
    }
}

// ------------------- Handle Delete -------------------
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $mysqli->query("DELETE FROM employees WHERE id=$del_id");
    $mysqli->query("DELETE FROM users WHERE id=$del_id");
    header('Location: employees.php');
    exit;
}

// ------------------- Fetch Employees -------------------
$emps = [];
$q = $mysqli->query("SELECT e.*, u.name AS username, d.name AS department_name FROM employees e LEFT JOIN users u ON e.email=u.email LEFT JOIN departments d ON e.department_id=d.id ORDER BY e.id ASC");
if ($q) $emps = $q->fetch_all(MYSQLI_ASSOC);
?>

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

h2, h4 {
    color: #004d40;
}

.table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}

.table th {
    background-color: #009688;
    color: #fff;
    text-transform: uppercase;
    padding: 10px;
}

.table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.table tr:nth-child(even) {
    background: #f7f9f9;
}

.btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}

.btn.blue { background: #009688; }
.btn.red { background: #e74c3c; }
.btn.blue:hover { background: #00796b; }
.btn.red:hover { background: #c0392b; }

.notice {
    background: #e0f7fa;
    border-left: 4px solid #009688;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 6px;
}

input, select {
    width: 100%;
    padding: 7px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 10px;
}

button.signin-btn {
    background: #009688;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 8px 14px;
    font-weight: 600;
    transition: background 0.3s ease;
}
button.signin-btn:hover { background: #00796b; }
</style>

<div class="card">
  <h2 style="text-align:center;">👔 Employees Management Dashboard</h2>

  <?php if ($success): ?>
    <div class="notice"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="notice" style="background:#fdecea;border-left-color:#c0392b;color:#7a2118">
      <?php foreach ($errors as $err) echo "<div>".htmlspecialchars($err)."</div>"; ?>
    </div>
  <?php endif; ?>

  <div style="display:flex; gap:25px; flex-wrap:wrap;">
    <div style="flex:2; min-width:600px;">
      <div style="margin-bottom:12px;">
        <a class="btn blue" id="showAddBtn">➕ Add Employee</a>
      </div>

      <table class="table card">
        <thead>
          <tr>
            <th>Full Name</th>
            <th>Username</th>
            <th>Department</th>
            <th>Role</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($emps as $em): ?>
            <tr>
              <td><?php echo htmlspecialchars($em['name']); ?></td>
              <td><?php echo htmlspecialchars($em['username']); ?></td>
              <td><?php echo htmlspecialchars($em['department_name']); ?></td>
              <td><?php echo htmlspecialchars($em['employee_type']); ?></td>
              <td><?php echo htmlspecialchars($em['email']); ?></td>
              <td>
                <a class="btn blue" href="?edit=<?php echo $em['id']; ?>">✎</a>
                <a class="btn red" href="?delete=<?php echo $em['id']; ?>" onclick="return confirm('Are you sure?')">✖</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div style="flex:1; min-width:300px;">
      <div class="card" id="addFormCard" style="display:none">
        <?php
        $edit_emp = null;
        if (isset($_GET['edit'])) {
            $edit_id = intval($_GET['edit']);
            foreach ($emps as $e) if ($e['id'] == $edit_id) $edit_emp = $e;
        }
        $is_edit = $edit_emp !== null;
        ?>
        <h4><?php echo $is_edit ? '✏️ Edit Employee' : 'Add Employee'; ?></h4>
        <form method="post">
          <input type="hidden" name="action" value="<?php echo $is_edit ? 'edit' : 'add'; ?>">
          <?php if ($is_edit) echo '<input type="hidden" name="id" value="'.intval($edit_emp['id']).'">'; ?>

          <label>Username</label>
          <input type="text" name="username" required value="<?php echo $is_edit ? htmlspecialchars($edit_emp['username']) : ''; ?>">
          <?php if (!$is_edit): ?>
          <label>Password</label>
          <input type="password" name="password" required>
          <?php endif; ?>
          <label>First Name</label>
          <input type="text" name="firstname" value="<?php echo $is_edit ? explode(' ', $edit_emp['name'])[0] : ''; ?>">
          <label>Last Name</label>
          <input type="text" name="lastname" value="<?php echo $is_edit ? explode(' ', $edit_emp['name'])[1] ?? '' : ''; ?>">
          <label>Telephone</label>
          <input type="text" name="telephone" value="<?php echo $is_edit ? htmlspecialchars($edit_emp['phone']) : ''; ?>">
          <label>Email</label>
          <input type="text" name="email" value="<?php echo $is_edit ? htmlspecialchars($edit_emp['email']) : ''; ?>">
          <label>Department</label>
          <select name="department">
            <?php foreach ($departments as $d): ?>
              <option value="<?php echo $d['id']; ?>" <?php echo ($is_edit && $d['id']==$edit_emp['department_id'])?'selected':''; ?>>
                <?php echo htmlspecialchars($d['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <label>Employee Type</label>
          <input type="text" name="employee_type" value="<?php echo $is_edit ? htmlspecialchars($edit_emp['employee_type']) : ''; ?>">
          <label>Salary</label>
          <input type="text" name="employee_salary" value="<?php echo $is_edit ? htmlspecialchars($edit_emp['salary']) : ''; ?>">
          <label>Hiring Date</label>
          <input type="date" name="employee_hiring_date" value="<?php echo $is_edit ? htmlspecialchars($edit_emp['hiring_date']) : ''; ?>">

          <div style="margin-top:8px; display:flex; justify-content:flex-end;">
            <button class="signin-btn" type="submit"><?php echo $is_edit ? 'Update' : 'Add'; ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
const showBtn = document.getElementById('showAddBtn');
const addCard = document.getElementById('addFormCard');
if (showBtn) showBtn.addEventListener('click', ()=> {
  addCard.style.display = addCard.style.display === 'none' ? 'block' : 'none';
  if(addCard.style.display==='block') addCard.scrollIntoView({behavior:'smooth', block:'center'});
});

<?php if(isset($_GET['edit'])): ?>
  addCard.style.display='block';
<?php endif; ?>
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
