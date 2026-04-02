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
    padding: 20px;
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

button, .btn {
    background: #009688;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    padding: 8px 14px;
    font-weight: 600;
    transition: background 0.3s ease;
    text-decoration: none;
}

button:hover, .btn:hover {
    background: #00796b;
}

#addDeptForm {
    background: #fafafa;
}
</style>
<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

// Initialize variables
$depts = [];
$edit = null;

// Fetch departments
$r = $mysqli->query("SELECT * FROM departments ORDER BY id ASC");
if ($r) $depts = $r->fetch_all(MYSQLI_ASSOC);

// Handle edit
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $stmt = $mysqli->prepare("SELECT * FROM departments WHERE id=? LIMIT 1");
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}?>




<div class="card" style="max-width:1200px; margin:40px auto;">
    <h2 style="text-align:center; margin-bottom:20px;">🏢 Departments Management Dashboard</h2>

    <div style="display:flex; gap:25px; flex-wrap:wrap;">

        <!-- Departments Table -->
        <div style="flex:2; min-width:500px;">
            <table class="table card" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Budget</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($depts as $d): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($d['id']); ?></td>
                            <td><?php echo htmlspecialchars($d['name']); ?></td>
                            <td><?php echo number_format($d['budget'],2); ?></td>
                            <td>
                                <a class="btn" href="?edit=<?php echo $d['id']; ?>">✎</a>
                                <a class="btn" style="background:#ef5350;" href="?delete=<?php echo $d['id']; ?>" onclick="return confirm('Are you sure?')">✖</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Sidebar: Add/Edit Form & Summary -->
        <div style="flex:1; min-width:300px; display:flex; flex-direction:column; gap:25px;">

            <!-- Add/Edit Department Form -->
            <div class="card">
                <h4>➕ <?php echo $edit ? "Edit Department" : "Add Department"; ?></h4>
                <button onclick="toggleForm()" style="width:100%; margin:10px 0;">Show/Hide Form</button>
                <div id="addDeptForm" style="display:none; border-top:1px solid #ddd; padding-top:15px;">
                    <form method="post">
                        <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
                        <?php if($edit): ?>
                            <input type="hidden" name="id" value="<?php echo intval($edit['id']); ?>">
                        <?php endif; ?>
                        <label>Name:</label>
                        <input type="text" name="name" value="<?php echo $edit ? htmlspecialchars($edit['name']) : ''; ?>" style="width:100%; padding:6px; margin-bottom:10px;">
                        <label>Description:</label>
                        <textarea name="description" style="width:100%; padding:6px; margin-bottom:10px;"><?php echo $edit ? htmlspecialchars($edit['description']) : ''; ?></textarea>
                        <label>Budget:</label>
                        <input type="text" name="budget" value="<?php echo $edit ? htmlspecialchars($edit['budget']) : '0.00'; ?>" style="width:100%; padding:6px; margin-bottom:10px;">
                        <button type="submit" class="btn" style="width:100%; margin-top:10px;"><?php echo $edit ? "Update" : "Add"; ?></button>
                    </form>
                </div>
            </div>

            <!-- Departments Summary -->
            <div class="card">
                <h4>📊 Departments Summary</h4>
                <ul style="list-style:none; padding:0; font-size:16px;">
                    <li><b>Total Departments:</b> <?php echo count($depts); ?></li>
                    <li><b>Total Budget:</b> <?php 
                        $totalBudget = array_sum(array_column($depts,'budget')); 
                        echo number_format($totalBudget,2);
                    ?></li>
                </ul>
            </div>

        </div>
    </div>
</div>

<script>
function toggleForm() {
    const form = document.getElementById("addDeptForm");
    form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
}

// Auto-show form if editing
<?php if($edit): ?>
document.getElementById("addDeptForm").style.display='block';
<?php endif; ?>
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
