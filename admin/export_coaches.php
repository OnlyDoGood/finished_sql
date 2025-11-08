<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/function.php";

// Export coaches as CSV
$filename = 'coaches_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$out = fopen('php://output', 'w');
// header row
fputcsv($out, ['id', 'name', 'created_at']);

// Try to select with created_at if exists
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM coaches LIKE 'created_at'");
if ($colCheck && mysqli_num_rows($colCheck) > 0) {
  $res = mysqli_query($conn, "SELECT id, name, created_at FROM coaches ORDER BY name ASC");
  while ($row = mysqli_fetch_assoc($res)) {
    fputcsv($out, [$row['id'], $row['name'], $row['created_at']]);
  }
} else {
  $res = mysqli_query($conn, "SELECT id, name FROM coaches ORDER BY name ASC");
  while ($row = mysqli_fetch_assoc($res)) {
    fputcsv($out, [$row['id'], $row['name'], '']);
  }
}

fclose($out);
exit();
