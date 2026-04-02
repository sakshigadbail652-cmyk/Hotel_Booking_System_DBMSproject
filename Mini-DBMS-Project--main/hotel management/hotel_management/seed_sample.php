<?php
/**
 * seed_sample.php
 * Inserts sample data into the application's database.
 * Safe to run multiple times (it checks for existing records by name/number).
 *
 * Run from browser: http://localhost/.../seed_sample.php
 * Or from CLI: php seed_sample.php
 */
require_once __DIR__ . '/db.php';

function exists($mysqli, $sql, $types = null, $params = []){
    $stmt = $mysqli->prepare($sql);
    if ($stmt && $types) $stmt->bind_param($types, ...$params);
    if (!$stmt) return false;
    $stmt->execute();
    $res = $stmt->get_result();
    $r = $res ? $res->fetch_assoc() : null;
    $stmt->close();
    if (!$r) return false;
    return array_values($r)[0] > 0;
}

$out = [];

// 1) Departments
$departments = [
    ['System Administration', 'System and infrastructure', 1000000000],
    ['Hotel Administration', 'Hotel operations', 535345000],
    ['Restaurant', 'Restaurant operations', 9999],
    ['Sport', 'Sport facility', 1000000],
    ['Medical', 'Medical service', 90000],
    ['Massage', 'Massage service', 600],
    ['Laundry', 'Laundry service', 700000],
    ['Room Service', 'Room service', 50000],
];

foreach ($departments as $d) {
    $name = $d[0]; $desc = $d[1]; $budget = $d[2];
    if (!exists($mysqli, 'SELECT COUNT(*) AS c FROM departments WHERE name = ?','s',[$name])){
        db_prepare_and_execute('INSERT INTO departments (name,description,budget) VALUES (?,?,?)','ssd',[$name,$desc,$budget]);
        $out[] = "Inserted department: $name";
    } else {
        $out[] = "Skipped existing department: $name";
    }
}

// helper: get department id by name
function dept_id($mysqli, $name){
    $stmt = $mysqli->prepare('SELECT id FROM departments WHERE name=? LIMIT 1');
    $stmt->bind_param('s',$name);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $res? intval($res['id']) : null;
}

// 2) Rooms (create ranges for two types)
$room_batches = [ ['101','110','King'], ['201','210','Queen'] ];
foreach ($room_batches as $batch){
    $start = intval($batch[0]); $end = intval($batch[1]); $type = $batch[2];
    for ($n = $start; $n <= $end; $n++){
        $num = (string)$n;
        if (!exists($mysqli,'SELECT COUNT(*) AS c FROM rooms WHERE number=?','s',[$num])){
            db_prepare_and_execute('INSERT INTO rooms (number,type,price,status) VALUES (?,?,?,?)','ssds',[$num,$type,0.00,'available']);
            $out[] = "Inserted room $num ($type)";
        }
    }
}

// 3) Restaurants
$restaurants = [
    ['Executive Lounge','06:30','22:00','Available only to guests who are staying in our executive rooms and suites...',30],
    ['Lobby Café','07:00','23:00','Open all day long, the Lobby Cafe is the perfect place...',100],
    ['Safir Restaurant','06:30','22:30','An eclectic mix of businessmen, government ministers and diplomats...',180],
];
foreach ($restaurants as $r){
    if (!exists($mysqli,'SELECT COUNT(*) AS c FROM restaurants WHERE name=?','s',[$r[0]])){
        db_prepare_and_execute('INSERT INTO restaurants (name,open_time,close_time,details,table_count) VALUES (?,?,?,?,?)','ssssi',[$r[0],$r[1],$r[2],$r[3],$r[4]]);
        $out[] = "Inserted restaurant: {$r[0]}";
    } else {
        $out[] = "Skipped existing restaurant: {$r[0]}";
    }
}

// 4) Sample users + employees
$employees = [
    ['alice','alice@example.com','Alice','Anderson','555-1001','System Administration','Manager','2500.00','2024-01-15'],
    ['bob','bob@example.com','Bob','Brown','555-1002','Hotel Administration','Reception','1200.00','2024-03-01'],
];

foreach ($employees as $e){
    list($username,$email,$fname,$lname,$phone,$deptName,$etype,$salary,$hdate) = $e;
    // skip if user exists
    if (!exists($mysqli,'SELECT COUNT(*) AS c FROM users WHERE email=?','s',[$email])){
        $pw = password_hash('password123', PASSWORD_DEFAULT);
        $role = 'user';
        $stmt = $mysqli->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss',$username,$email,$pw,$role);
        $stmt->execute();
        $uid = $stmt->insert_id;
        $stmt->close();
        $out[] = "Created user $username ($email)";
        // insert employee row
        $deptid = dept_id($mysqli,$deptName) ?: null;
        $fullname = $fname . ' ' . $lname;
        $stmt2 = $mysqli->prepare('INSERT INTO employees (name,email,department_id,phone,employee_type,salary,hiring_date) VALUES (?,?,?,?,?,?,?)');
        $stmt2->bind_param('ssissss',$fullname,$email,$deptid,$phone,$etype,$salary,$hdate);
        $stmt2->execute();
        $stmt2->close();
        $out[] = "Created employee for $fullname";
    } else {
        $out[] = "Skipped existing user/employee: $email";
    }
}

// 5) Sample reservation (book first available room in 101-110 for sample dates)
$sample_checkin = date('Y-m-d', strtotime('+7 days'));
$sample_checkout = date('Y-m-d', strtotime('+10 days'));
$resRoomStmt = $mysqli->prepare("SELECT id FROM rooms WHERE number BETWEEN '101' AND '110' LIMIT 1");
$resRoomStmt->execute(); $rres = $resRoomStmt->get_result()->fetch_assoc(); $resRoomStmt->close();
if ($rres){
    $room_id = intval($rres['id']);
    // find a user id
    $u = $mysqli->query("SELECT id FROM users LIMIT 1"); $uu = $u? $u->fetch_assoc():null;
    $uid = $uu? intval($uu['id']): null;
    if ($uid && !exists($mysqli,'SELECT COUNT(*) AS c FROM reservations WHERE room_id=? AND checkin=? AND checkout=?','iss',[$room_id,$sample_checkin,$sample_checkout])){
        db_prepare_and_execute('INSERT INTO reservations (user_id,room_id,checkin,checkout,customer_tc) VALUES (?,?,?,?,?)','iisss',[$uid,$room_id,$sample_checkin,$sample_checkout,'333333']);
        $out[] = "Created reservation for room id $room_id from $sample_checkin to $sample_checkout";
    } else {
        $out[] = "Skipped reservation (exists or missing user)";
    }
}

// Output results
if (php_sapi_name() === 'cli'){
    foreach ($out as $line) echo $line . PHP_EOL;
} else {
    echo '<pre>' . htmlspecialchars(implode("\n", $out)) . '</pre>';
}

echo '\nDone.';
