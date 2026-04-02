<?php
require_once __DIR__ . '/../db.php';

if (!function_exists('is_logged_in')){
  function is_logged_in(){
    return isset($_SESSION['user']);
  }
}

if (!function_exists('is_admin')){
  function is_admin(){
    return is_logged_in() && isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
  }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Hotel Management</title>
  <!-- Use a clean modern UI font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="topbar">
  <div class="container">
    <div class="logo"><span class="ico">🏨</span><span class="title">Hotel Vidarbha heritage</span></div>
    <div class="account">
      <?php if (is_logged_in()): ?>
        <span class="muted"><?php echo htmlspecialchars($_SESSION['user']['name'] ?? $_SESSION['user']['email'] ?? 'Account'); ?></span>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="container">
  <?php if (!empty($_SESSION['flash'])): ?>
    <?php $__flash_msg = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div id="site-flash-modal" class="site-flash-modal" role="alert">
      <div class="site-flash-inner">
        <div class="site-flash-text"><?php echo htmlspecialchars($__flash_msg); ?></div>
        <button type="button" class="site-flash-close" aria-label="Dismiss">×</button>
      </div>
    </div>
    <style>
      .site-flash-modal{display:none;position:fixed;right:20px;top:20px;z-index:9999;max-width:360px;background:#e8f5e9;border-left:4px solid #1b5e20;color:#1b5e20;padding:12px 14px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.12);font-weight:600}
      .site-flash-inner{display:flex;align-items:center;gap:10px}
      .site-flash-text{flex:1;font-size:14px}
      .site-flash-close{background:transparent;border:none;font-size:20px;line-height:1;color:#1b5e20;cursor:pointer;padding:0}
      @media(max-width:600px){.site-flash-modal{left:10px;right:10px;top:10px;max-width:calc(100% - 20px)}}
    </style>
    <script>
      (function(){
        var modal = document.getElementById('site-flash-modal');
        if(!modal) return;
        modal.style.display = 'block';
        var close = modal.querySelector('.site-flash-close');
        function removeModal(){ if(modal){ modal.parentNode && modal.parentNode.removeChild(modal); }}
        close && close.addEventListener('click', removeModal);
        // auto-hide after 5 seconds
        setTimeout(removeModal, 5000);
      })();
    </script>
  <?php endif; ?>
  <!-- If the user is on login page, show centered page-wrap, otherwise render admin layout -->
  <?php if(basename($_SERVER['PHP_SELF']) === 'login.php'): ?>
    <div class="page-wrap">
      <!-- page content starts -->
  <?php else: ?>
    <!-- horizontal tabs navigation (dashboard pages) -->
    <?php $__cur = basename($_SERVER['PHP_SELF']); ?>
    <div class="tabs card">
      <a class="tab<?php echo $__cur==='dashboard.php' ? ' active' : ''; ?>" href="dashboard.php">Dashboard</a>
      <a class="tab<?php echo $__cur==='employees.php' ? ' active' : ''; ?>" href="employees.php">Employees</a>
      <a class="tab<?php echo $__cur==='reservations.php' ? ' active' : ''; ?>" href="reservations.php">Reservation</a>
      <a class="tab<?php echo $__cur==='rooms.php' ? ' active' : ''; ?>" href="rooms.php">Rooms</a>
      <a class="tab<?php echo $__cur==='departments.php' ? ' active' : ''; ?>" href="departments.php">Departments</a>
      <a class="tab<?php echo $__cur==='restaurants.php' ? ' active' : ''; ?>" href="restaurants.php">Restaurants</a>
      </div>
    <div style="padding-top:12px">
      <!-- page content starts -->
  <?php endif; ?>
