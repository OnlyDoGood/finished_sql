<?php
if (session_status() == PHP_SESSION_NONE) session_start();

// simple handler for coach booking form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

require_once 'config/db.php';

$userId = isset($_SESSION['userid']) ? (int) $_SESSION['userid'] : 0;
if ($userId <= 0) {
    $_SESSION['booking_error'] = 'You must be logged in to book a coach.';
    header('Location: dashboard.php');
    exit();
}

$csrf = $_POST['csrf_token'] ?? '';
if (empty($csrf) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
    $_SESSION['booking_error'] = 'Invalid session. Please refresh the page and try again.';
    header('Location: dashboard.php');
    exit();
}

$coach_id = isset($_POST['coach_id']) ? (int) $_POST['coach_id'] : 0;
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';

if ($coach_id <= 0 || empty($date) || empty($time)) {
    $_SESSION['booking_error'] = 'Please select a coach, date and time.';
    header('Location: dashboard.php');
    exit();
}

// Basic validation: date not in the past
$today = date('Y-m-d');
if ($date < $today) {
    $_SESSION['booking_error'] = 'Please pick a date today or in the future.';
    header('Location: dashboard.php');
    exit();
}

// Lookup coach name from posted id — since dashboard uses a static list there is no DB lookup here.
// Ensure coaches table exists and seed sample coaches if empty
$createCoaches = "CREATE TABLE IF NOT EXISTS coaches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($createCoaches);

// seed sample coaches if table empty
$res = $conn->query("SELECT COUNT(*) AS cnt FROM coaches");
if ($res) {
    $row = $res->fetch_assoc();
    if (isset($row['cnt']) && (int)$row['cnt'] === 0) {
        $conn->query("INSERT INTO coaches (name) VALUES ('Odogwu'),('Habeeb'),('Nifex')");
    }
    $res->free();
}

// Try to fetch coach name from DB
$coach_name = null;
$stmtC = $conn->prepare('SELECT name FROM coaches WHERE id = ? LIMIT 1');
if ($stmtC) {
    $stmtC->bind_param('i', $coach_id);
    if ($stmtC->execute()) {
        $rc = $stmtC->get_result();
        if ($rc && $rc->num_rows === 1) {
            $coach_name = $rc->fetch_assoc()['name'];
        }
        if ($rc) $rc->free();
    }
    $stmtC->close();
}
// Fallback mapping if not found
if (empty($coach_name)) {
    $coach_map = [
        1 => 'Odogwu',
        2 => 'Habeeb',
        3 => 'Nifex'
    ];
    $coach_name = isset($coach_map[$coach_id]) ? $coach_map[$coach_id] : 'Coach #' . $coach_id;
}
// If you later adjust coaches table, this will pick the DB value first.

// Ensure bookings table exists (lightweight helper)
$createSql = "CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    coach_id INT NOT NULL,
    coach_name VARCHAR(255),
    date DATE,
    time TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($createSql);

// Prevent double-booking: check same coach/date/time
$checkSql = $conn->prepare('SELECT id FROM bookings WHERE coach_id = ? AND date = ? AND time = ? LIMIT 1');
if ($checkSql) {
    $checkSql->bind_param('iss', $coach_id, $date, $time);
    $checkSql->execute();
    $resCheck = $checkSql->get_result();
    if ($resCheck && $resCheck->num_rows > 0) {
        $_SESSION['booking_error'] = 'That coach is already booked at the selected time. Please choose another time.';
        header('Location: dashboard.php');
        exit();
    }
    if ($resCheck) $resCheck->free();
    $checkSql->close();
}

// Prevent user from double-booking themselves at same date/time
$checkUser = $conn->prepare('SELECT id FROM bookings WHERE user_id = ? AND date = ? AND time = ? LIMIT 1');
if ($checkUser) {
    $checkUser->bind_param('iss', $userId, $date, $time);
    $checkUser->execute();
    $resU = $checkUser->get_result();
    if ($resU && $resU->num_rows > 0) {
        $_SESSION['booking_error'] = 'You already have a booking at that date and time.';
        header('Location: dashboard.php');
        exit();
    }
    if ($resU) $resU->free();
    $checkUser->close();
}

// Insert booking
$stmt = $conn->prepare('INSERT INTO bookings (user_id, coach_id, coach_name, date, time) VALUES (?, ?, ?, ?, ?)');
if (!$stmt) {
    $_SESSION['booking_error'] = 'Database error (prepare failed).';
    header('Location: dashboard.php');
    exit();
}
$coach_name = substr($coach_name,0,250);
$stmt->bind_param('iisss', $userId, $coach_id, $coach_name, $date, $time);
if ($stmt->execute()) {
    $_SESSION['booking_success'] = 'Your session has been booked. We will contact you with any updates.';
} else {
    $_SESSION['booking_error'] = 'Failed to save booking. Please try again.';
}
$stmt->close();

header('Location: dashboard.php');
exit();
