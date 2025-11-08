<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');
$res = $conn->query('SELECT id, email, fitness_goals, weight_goal, target_date FROM users LIMIT 5');
$rows = [];
if ($res) {
    while ($r = $res->fetch_assoc()) $rows[] = $r;
}
echo json_encode($rows, JSON_PRETTY_PRINT);
