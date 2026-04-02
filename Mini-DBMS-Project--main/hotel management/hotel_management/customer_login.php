<?php
require_once __DIR__ . '/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = db_prepare_and_execute('SELECT id,name,email,password,role FROM users WHERE email = ? LIMIT 1','s',[$email]);
    if ($stmt) {
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        if ($user && password_verify($password, $user['password']) && $user['role'] === 'user') {
            $_SESSION['user'] = [
                'id'=>$user['id'],
                'name'=>$user['name'],
                'email'=>$user['email'],
                'role'=>$user['role']
            ];
            header('Location: customer_dashboard.php'); exit;
        } else {
            $error = 'Invalid customer credentials or not a customer';
        }
    } else {
        $error = 'Invalid credentials';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Login - Hotel</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}
body::before {
  content: "";
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;
  opacity: 0.25;
  filter: blur(6px);
  z-index: 0;
}
.login-card {
  backdrop-filter: blur(18px);
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.3);
  width: 380px;
  padding: 35px 30px;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.4);
  text-align: center;
  color: white;
  z-index: 2;
  position: relative;
  animation: fadeIn 1s ease-in-out;
}
@keyframes fadeIn {from{opacity:0;transform:translateY(25px);}to{opacity:1;transform:translateY(0);}}
.login-card h2 {
  font-size: 24px;
  color: #f1c40f;
  margin-bottom: 8px;
}
.login-card .sub {
  color: #dcdde1;
  font-size: 14px;
  margin-bottom: 25px;
}
.input-group {
  display: flex;
  align-items: center;
  background: rgba(255,255,255,0.2);
  border-radius: 10px;
  padding: 10px 15px;
  margin-bottom: 18px;
  transition: 0.3s;
}
.input-group:focus-within {
  background: rgba(255,255,255,0.3);
  box-shadow: 0 0 0 2px #f1c40f55;
}
.input-group input {
  border: none;
  outline: none;
  background: transparent;
  width: 100%;
  font-size: 15px;
  color: white;
}
.input-group input::placeholder {color: #eee;}
.signin-btn {
  background: linear-gradient(135deg, #f1c40f, #f39c12);
  color: #222;
  font-weight: 600;
  border: none;
  padding: 10px 25px;
  border-radius: 10px;
  cursor: pointer;
  font-size: 16px;
  margin-top: 10px;
  transition: 0.3s;
}
.signin-btn:hover {transform: scale(1.05); background: linear-gradient(135deg, #ffd700, #f39c12);}
.reset-link {
  color: #f1c40f;
  text-decoration: none;
  font-size: 14px;
  display: block;
  margin-top: 12px;
}
.reset-link:hover {text-decoration: underline;}
.error-msg {
  background: rgba(255, 0, 0, 0.2);
  color: #ff6b6b;
  padding: 8px;
  border-radius: 8px;
  margin-bottom: 12px;
  font-size: 14px;
}
</style>
</head>
<body>

<div class="login-card">
  <h2>Customer Login</h2>
  <p class="sub">Access your bookings</p>
  <?php if(!empty($error)): ?>
    <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="input-group">
      <input type="email" name="email" placeholder="Your email" required>
    </div>
    <div class="input-group">
      <input type="password" name="password" placeholder="Password" required>
    </div>
    <button class="signin-btn" type="submit">Sign In</button>
  </form>
  <a class="reset-link" href="register.php">Register as Customer</a>
  <a class="reset-link" href="login.php">Back to main login</a>
</div>

</body>
</html>
