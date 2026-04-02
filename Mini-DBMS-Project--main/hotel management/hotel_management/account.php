<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$user = $_SESSION['user'];
// update profile
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='update'){
    $name = $_POST['name']; $email = $_POST['email'];
    db_prepare_and_execute('UPDATE users SET name=?, email=? WHERE id=?','ssi',[$name,$email,$user['id']]);
    // refresh session
    $_SESSION['user']['name']=$name; $_SESSION['user']['email']=$email;
    $user = $_SESSION['user'];
    $msg = 'Profile updated';
}

?>
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="card">
  <h2>My Account</h2>
  <?php if(!empty($msg)): ?><div class="muted"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="post" style="max-width:480px">
    <input type="hidden" name="action" value="update">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>">
    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
    <div style="margin-top:8px"><button class="btn">Save</button></div>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
