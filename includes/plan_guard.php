<?php
// Ensures a logged-in user has a membership plan selected.
if (session_status() === PHP_SESSION_NONE) session_start();

// Only enforce for regular users; admins may bypass if needed (admin pages shouldn't include this guard).
if (!isset($_SESSION['userid'])) {
  header('Location: index.php');
  exit();
}

// If plan isn't set, redirect to membership form to choose one.
if (empty($_SESSION['plan'])) {
  // Avoid redirect loop if we're already on membership form
  $self = basename($_SERVER['PHP_SELF'] ?? '');
  if ($self !== 'membership.php') {
    header('Location: membership.php');
    exit();
  }
}

// If plan exists, nothing to do; pages that include this file can assume $_SESSION['plan'] is set.

?>
