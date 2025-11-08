<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

require_once 'config/db.php';

$userId = isset($_SESSION['userid']) ? (int) $_SESSION['userid'] : 0;
if ($userId <= 0) {
    $_SESSION['booking_error'] = 'You must be logged in to cancel a booking.';
    header('Location: dashboard.php');
    exit();
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$csrf = $_POST['csrf_token'] ?? '';
if (empty($csrf) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
    $_SESSION['booking_error'] = 'Invalid session. Please refresh the page and try again.';
    header('Location: dashboard.php');
    exit();
}

if ($id <= 0) {
    $_SESSION['booking_error'] = 'Invalid booking id.';
    header('Location: dashboard.php');
    exit();
}

// Verify ownership
$stmt = $conn->prepare('SELECT user_id FROM bookings WHERE id = ? LIMIT 1');
if ($stmt) {
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        if ((int)$row['user_id'] !== $userId) {
            $_SESSION['booking_error'] = 'You are not allowed to cancel this booking.';
            header('Location: dashboard.php');
            exit();
        }
    } else {
        $_SESSION['booking_error'] = 'Booking not found.';
        header('Location: dashboard.php');
        exit();
    }
    $stmt->close();
} else {
    $_SESSION['booking_error'] = 'Database error.';
    header('Location: dashboard.php');
    exit();
}

// Delete booking
$del = $conn->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
if ($del) {
    $del->bind_param('ii', $id, $userId);
    if ($del->execute()) {
        $_SESSION['booking_success'] = 'Booking cancelled successfully.';
    } else {
        $_SESSION['booking_error'] = 'Failed to cancel booking.';
    }
    $del->close();
} else {
    $_SESSION['booking_error'] = 'Database error.';
}

header('Location: dashboard.php');
exit();
