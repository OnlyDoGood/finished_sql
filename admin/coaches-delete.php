<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once "../config/function.php";

if (!isset($_GET['id'])) {
  redirect('coaches.php', 'No id provided');
}
$id = validate($_GET['id']);
$deleted = deleteQuery('coaches', $id);
if ($deleted) {
  redirect('coaches.php', 'Coach deleted successfully');
} else {
  redirect('coaches.php', 'Failed to delete coach');
}
