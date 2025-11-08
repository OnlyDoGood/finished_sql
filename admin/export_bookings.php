<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/function.php";

// Accept same filters as bookings list via GET
$where = [];
if (!empty($_GET['coach_id'])) {
  $coach_id = validate($_GET['coach_id']);
  $where[] = "b.coach_id='" . $coach_id . "'";
}
if (!empty($_GET['date'])) {
  $date = validate($_GET['date']);
  $where[] = "b.date='" . $date . "'";
}
if (!empty($_GET['q'])) {
  $q = validate($_GET['q']);
  $where[] = "(u.name LIKE '%" . $q . "%' OR u.email LIKE '%" . $q . "%')";
}
$where_sql = '';
if (!empty($where)) $where_sql = 'WHERE ' . implode(' AND ', $where);

$filename = 'bookings_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);
$out = fopen('php://output', 'w');
// header
fputcsv($out, ['id','user_name','user_email','coach_name','date','time','created_at']);

$query = "SELECT b.id, b.user_id, b.coach_id, b.coach_name, b.date, b.time, b.created_at, u.name AS user_name, u.email AS user_email, c.name AS coach_db_name FROM bookings b LEFT JOIN users u ON u.id = b.user_id LEFT JOIN coaches c ON c.id = b.coach_id " . $where_sql . " ORDER BY b.date DESC, b.time DESC";
$res = mysqli_query($conn, $query);
if ($res) {
  while ($row = mysqli_fetch_assoc($res)) {
    $coachName = $row['coach_db_name'] ?: $row['coach_name'];
    fputcsv($out, [$row['id'], $row['user_name'], $row['user_email'], $coachName, $row['date'], $row['time'], $row['created_at']]);
  }
}

fclose($out);
exit();
