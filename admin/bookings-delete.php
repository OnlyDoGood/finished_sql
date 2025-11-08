<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once "../config/function.php";

if (!isset($_GET['id'])) {
  redirect('bookings.php', 'No id provided');
}
$id = validate($_GET['id']);
$deleted = deleteQuery('bookings', $id);
if ($deleted) {
  redirect('bookings.php', 'Booking deleted successfully');
} else {
  redirect('bookings.php', 'Failed to delete booking');
}
