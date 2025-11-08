<?php
if (session_status() == PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: schedule.php');
  exit();
}

require_once 'config/db.php';

$userId = isset($_SESSION['userid']) ? (int) $_SESSION['userid'] : 0;
if ($userId <= 0) {
  $_SESSION['booking_error'] = 'You must be logged in to book a class.';
  header('Location: schedule.php');
  exit();
}

$csrf = $_POST['csrf_token'] ?? '';
if (empty($csrf) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
  $_SESSION['booking_error'] = 'Invalid session. Please refresh the page and try again.';
  header('Location: schedule.php');
  exit();
}

$class_name = trim($_POST['class_name'] ?? '');
$trainer = trim($_POST['trainer'] ?? '');
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';

if (empty($class_name) || empty($date) || empty($time)) {
  $_SESSION['booking_error'] = 'Please provide class, date and time.';
  header('Location: schedule.php');
  exit();
}

$today = date('Y-m-d');
if ($date < $today) {
  $_SESSION['booking_error'] = 'Please pick a date today or in the future.';
  header('Location: schedule.php');
  exit();
}

// Ensure bookings table exists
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

// Prevent user double-booking at same date/time
$checkUser = $conn->prepare('SELECT id FROM bookings WHERE user_id = ? AND date = ? AND time = ? LIMIT 1');
if ($checkUser) {
  $checkUser->bind_param('iss', $userId, $date, $time);
  $checkUser->execute();
  $resU = $checkUser->get_result();
  if ($resU && $resU->num_rows > 0) {
    $_SESSION['booking_error'] = 'You already have a booking at that date and time.';
    header('Location: schedule.php');
    exit();
  }
  if ($resU) $resU->free();
  $checkUser->close();
}

// Insert booking - store class name in coach_name, set coach_id to 0
$stmt = $conn->prepare('INSERT INTO bookings (user_id, coach_id, coach_name, date, time) VALUES (?, ?, ?, ?, ?)');
if (!$stmt) {
  $_SESSION['booking_error'] = 'Database error (prepare failed).';
  header('Location: schedule.php');
  exit();
}
$storeName = 'Class: ' . substr($class_name,0,200) . (empty($trainer) ? '' : ' (with ' . substr($trainer,0,100) . ')');
$zero = 0;
$stmt->bind_param('iisss', $userId, $zero, $storeName, $date, $time);
if ($stmt->execute()) {
  $_SESSION['booking_success'] = 'Your class has been booked.';
} else {
  $_SESSION['booking_error'] = 'Failed to save booking. Please try again.';
}
$stmt->close();

header('Location: schedule.php');
exit();
