<?php
// db.php - connects to MySQL and ensures schema exists. Uses mysqli and prepared statements.
session_start();

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'hotel_management_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
if ($mysqli->connect_errno) {
    die('DB connect error: ' . $mysqli->connect_error);
}

// Create database if not exists
$mysqli->query("CREATE DATABASE IF NOT EXISTS `".$DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db($DB_NAME);

// Create tables
$queries = [
    "CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120), email VARCHAR(150) UNIQUE, password VARCHAR(255), role ENUM('admin','user') DEFAULT 'user', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
    "CREATE TABLE IF NOT EXISTS departments (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120), description TEXT)",
    "CREATE TABLE IF NOT EXISTS employees (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(140), email VARCHAR(150), department_id INT, phone VARCHAR(40), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL)",
    "CREATE TABLE IF NOT EXISTS rooms (id INT AUTO_INCREMENT PRIMARY KEY, number VARCHAR(30), type VARCHAR(80), status ENUM('available','occupied','maintenance') DEFAULT 'available', price DECIMAL(10,2) DEFAULT 0.00)",
    "CREATE TABLE IF NOT EXISTS reservations (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, room_id INT, checkin DATE, checkout DATE, status ENUM('booked','checked_in','checked_out','cancelled') DEFAULT 'booked', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL, FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL)",
];

foreach ($queries as $q) {
    $mysqli->query($q);
}

// Ensure user profile columns exist (phone, adhar, gender, blood_group)
$checkCols = [
    "phone VARCHAR(40) DEFAULT NULL",
    "adhar VARCHAR(80) DEFAULT NULL",
    "gender ENUM('male','female','other') DEFAULT NULL",
    "blood_group VARCHAR(10) DEFAULT NULL",
];
foreach ($checkCols as $colDef) {
    // extract column name
    preg_match('/^([a-z_]+)/', $colDef, $m);
    $col = $m[1];
    $res = $mysqli->query("SHOW COLUMNS FROM users LIKE '".$col."'");
    if ($res && $res->num_rows === 0) {
        $mysqli->query("ALTER TABLE users ADD COLUMN " . $colDef);
    }
}

// Seed default admin user if not exists
$stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$adminEmail = 'admin@example.com';
$stmt->bind_param('s', $adminEmail);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $stmt2 = $mysqli->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
    $pw = password_hash('admin123', PASSWORD_DEFAULT);
    $role = 'admin';
    $name = 'Administrator';
    $stmt2->bind_param('ssss', $name, $adminEmail, $pw, $role);
    $stmt2->execute();
    $stmt2->close();
}
$stmt->close();

// Helper: safe query with prepared statements wrapper
function db_prepare_and_execute($sql, $types = null, $params = []){
    global $mysqli;
    $stmt = $mysqli->prepare($sql);
    if ($stmt === false) return false;
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}
// Ensure reservations table has payment columns
$resCheck = $mysqli->query("SHOW COLUMNS FROM reservations LIKE 'payment_method'");
if ($resCheck && $resCheck->num_rows === 0) {
    $mysqli->query("ALTER TABLE reservations ADD COLUMN payment_method VARCHAR(60) DEFAULT NULL, ADD COLUMN payment_amount DECIMAL(10,2) DEFAULT 0.00, ADD COLUMN payment_status ENUM('pending','paid','failed') DEFAULT 'pending'");
}

// Ensure payment_status enum includes refunded/partially_paid and refund_amount exists
$statusCheck = $mysqli->query("SHOW COLUMNS FROM reservations LIKE 'payment_status'");
if ($statusCheck && $statusCheck->num_rows > 0) {
    // modify to include new values (safe to run repeatedly)
    $mysqli->query("ALTER TABLE reservations MODIFY COLUMN payment_status ENUM('pending','paid','failed','partially_paid','refunded') DEFAULT 'pending'");
}
$refundCheck = $mysqli->query("SHOW COLUMNS FROM reservations LIKE 'refund_amount'");
if ($refundCheck && $refundCheck->num_rows === 0) {
    $mysqli->query("ALTER TABLE reservations ADD COLUMN refund_amount DECIMAL(10,2) DEFAULT 0.00");
}
