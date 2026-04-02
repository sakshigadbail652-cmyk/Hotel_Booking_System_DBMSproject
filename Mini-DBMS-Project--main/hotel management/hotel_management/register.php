<?php
require_once 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $adhar = trim($_POST['adhar'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $blood = trim($_POST['blood_group'] ?? '');

    if (!$name || !$email || !$password || !$confirm) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $stmt = db_prepare_and_execute("SELECT id FROM users WHERE email = ?", 's', [$email]);
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            $pwHash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            $stmt2 = db_prepare_and_execute(
                "INSERT INTO users (name, email, password, role, phone, adhar, gender, blood_group) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                'ssssssss',
                [$name, $email, $pwHash, $role, $phone, $adhar, $gender, $blood]
            );
            if ($stmt2) {
                $stmt3 = db_prepare_and_execute("SELECT id, name, email, role FROM users WHERE email = ?", 's', [$email]);
                $stmt3->bind_result($uid, $uname, $uemail, $urole);
                if ($stmt3->fetch()) {
                    $_SESSION['user'] = [
                        'id' => $uid,
                        'name' => $uname,
                        'email' => $uemail,
                        'role' => $urole
                    ];
            // Redirect using a robust path (handles different URL base paths)
            $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $base . '/customer_dashboard.php');
                    exit;
                }
                $stmt3->close();
            } else {
                $error = "Registration failed. Please try again.";
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Hotel Vidarbha Heritage</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    /* ====== BASIC PAGE STYLE ====== */
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Poppins", sans-serif; }
    body {
      background: linear-gradient(to right, #fdfcfb, #e2d1c3);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    /* ====== MAIN CONTAINER ====== */
    .container {
      display: flex;
      background: #fff;
      border-radius: 20px;
      overflow: hidden;
      max-width: 1150px;
      width: 100%;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    /* ====== LEFT PANEL ====== */
    .left {
      flex: 1;
      background: #444;
      color: #fff;
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .left h1 {
      font-size: 26px;
      color: #ffcc00;
      margin-bottom: 10px;
    }
    .left p {
      font-size: 15px;
      color: #ddd;
      margin-bottom: 25px;
      line-height: 1.6;
    }

    .left ul {
      list-style: none;
      margin-bottom: 30px;
    }

    .left ul li {
      margin-bottom: 12px;
      font-size: 15px;
    }

    .left ul li::before {
      content: "✔️ ";
      color: #32cd32;
    }

    .social-buttons {
      display: flex;
      gap: 15px;
    }

    .social-btn {
      flex: 1;
      background: #ffcc00;
      color: #000;
      border: none;
      padding: 10px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .social-btn:hover {
      background: #ffb300;
      transform: translateY(-2px);
    }

    /* ====== RIGHT PANEL ====== */
    .right {
      flex: 1;
      padding: 50px 40px;
      background: #fff;
    }

    .right h2 {
      color: #ffcc00;
      text-align: center;
      font-size: 24px;
      margin-bottom: 10px;
    }

    .right p {
      color: #666;
      text-align: center;
      margin-bottom: 25px;
    }

    /* ====== FORM ====== */
    form {
      width: 100%;
    }

    .input-group {
      display: flex;
      align-items: center;
      background: #f8f8f8;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 15px;
      padding: 10px;
      transition: all 0.3s ease;
    }

    .input-group:focus-within {
      border-color: #ffcc00;
      box-shadow: 0 0 6px rgba(255,204,0,0.4);
    }

    .icon {
      margin-right: 10px;
      font-size: 18px;
      color: #888;
    }

    .input-group input,
    .input-group select {
      border: none;
      background: transparent;
      outline: none;
      font-size: 15px;
      width: 100%;
      color: #333;
    }

    .input-group input::placeholder {
      color: #aaa;
    }

    /* ====== PASSWORD FEEDBACK ====== */
    #pw-feedback {
      font-size: 13px;
      color: #666;
      margin-bottom: 10px;
      display: none;
    }

    label {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
      font-size: 14px;
      color: #333;
    }

    /* ====== BUTTON ====== */
    .signin-btn {
      width: 100%;
      background: #ffcc00;
      color: #000;
      font-weight: 600;
      padding: 12px;
      border: none;
      border-radius: 8px;
      transition: all 0.3s ease;
      cursor: pointer;
      font-size: 16px;
    }

    .signin-btn:hover {
      background: #ffb300;
      transform: translateY(-2px);
    }

    p.bottom-text {
      text-align: center;
      margin-top: 15px;
      color: #465c5c;
    }

    p.bottom-text a {
      color: #ffcc00;
      text-decoration: none;
      font-weight: 600;
    }

    p.bottom-text a:hover {
      text-decoration: underline;
    }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 900px) {
      .container {
        flex-direction: column;
      }
      .left, .right {
        padding: 30px 25px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- LEFT SIDE -->
    <div class="left">
      <h1>Welcome to memorable stays</h1>
      <p>Register to manage bookings, request services, and enjoy exclusive benefits.  
        Your privacy and comfort are our top priorities.</p>
      <ul>
        <li>Secure, password-protected account</li>
        <li>Manage reservations & cancellations</li>
        <li>Special requests & personalized services</li>
      </ul>
      <div class="social-buttons">
        <button class="social-btn">Sign up with Google</button>
        <button class="social-btn">Sign up with Apple</button>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
      <h2>Get Started</h2>
      <p>Create your account to manage bookings and reservations.</p>

  <form id="registerForm" method="POST" action="">
        <div class="input-group">
          <span class="icon">👤</span>
          <input type="text" name="name" placeholder="Full Name" required aria-label="Full name">
        </div>

        <div class="input-group">
          <span class="icon">✉️</span>
          <input type="email" name="email" placeholder="Email Address" required aria-label="Email address">
        </div>

        <div class="input-group">
          <span class="icon">📞</span>
          <input type="text" name="phone" placeholder="Mobile Number" aria-label="Mobile number">
        </div>

        <div class="input-group">
          <span class="icon">🆔</span>
          <input type="text" name="adhar" placeholder="Aadhar / ID Number" aria-label="Aadhar number">
        </div>

        <div class="input-group">
          <span class="icon">🔒</span>
          <input id="password" type="password" name="password" placeholder="Password (min 6 chars)" minlength="6" required aria-label="Password">
        </div>

        <div style="display:flex;gap:8px;">
          <div style="flex:1" class="input-group">
            <span class="icon">🔒</span>
            <input id="confirm" type="password" name="confirm" placeholder="Confirm Password" minlength="6" required aria-label="Confirm password">
          </div>
          <div style="width:140px" class="input-group">
            <span class="icon">🩸</span>
            <select name="blood_group" style="width:100%;padding:10px;border-radius:6px;border:1px solid #e6e6e6">
              <option value="">Blood Group</option>
              <option>O+</option><option>O-</option>
              <option>A+</option><option>A-</option>
              <option>B+</option><option>B-</option>
              <option>AB+</option><option>AB-</option>
            </select>
          </div>
        </div>

        <div class="input-group">
          <span class="icon">⚧</span>
          <select name="gender" style="width:100%;padding:10px;border-radius:6px;border:1px solid #e6e6e6">
            <option value="">Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
          </select>
        </div>

        <div id="pw-feedback"></div>

        <label>
          <input id="showPw" type="checkbox"> Show passwords
        </label>

        <button class="signin-btn" type="submit">Register & Login</button>
      </form>

      <p class="bottom-text">
        <?php $baseHref = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/index.php'; ?>
        Already have an account? <a href="<?php echo htmlspecialchars($baseHref); ?>">Login here</a>
      </p>
    </div>
  </div>

  <script>
    // ===== PASSWORD STRENGTH + TOGGLE =====
    const pw = document.getElementById('password');
    const conf = document.getElementById('confirm');
    const fb = document.getElementById('pw-feedback');
    const show = document.getElementById('showPw');

    pw.addEventListener('input', () => {
      const strength = strengthText(pw.value);
      fb.style.display = 'block';
      fb.textContent = strength;
      fb.style.color =
        strength === 'Strong password' ? 'green' :
        strength === 'Good password' ? 'orange' :
        '#d33';
    });

    function strengthText(p) {
      if (!p) return '';
      let score = 0;
      if (p.length >= 8) score++;
      if (/[A-Z]/.test(p)) score++;
      if (/[0-9]/.test(p)) score++;
      if (/[^A-Za-z0-9]/.test(p)) score++;
      if (score <= 1) return 'Weak password';
      if (score === 2) return 'Fair password';
      if (score === 3) return 'Good password';
      return 'Strong password';
    }

    show.addEventListener('change', () => {
      const type = show.checked ? 'text' : 'password';
      pw.type = type;
      conf.type = type;
    });
  </script>
</body>
</html>


