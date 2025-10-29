<?php
// Admin dashboard - lightweight admin guard
// Load DB connection early so $conn is available for role checks and queries
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// ✅ Load DB connection and functions
require_once '../config/function.php';

// ✅ Allow access only if admin is logged in
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit();
}

// Aggregate metrics
$totals = [
  'users' => 0,
  'profiles' => 0,
  'admins' => 0,
  // 'avg_age' => null,
  // 'avg_bmi' => null,
];

// total users
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM users WHERE role='user'");
if ($stmt) {
  $stmt->execute();
  $r = $stmt->get_result();
  $totals['users'] = (int) ($r->fetch_assoc()['c'] ?? 0);
  $stmt->close();
}

// ✅ Count total admins (role = 'admin')
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM users WHERE role='admin'");
if ($stmt) {
  $stmt->execute();
  $r = $stmt->get_result();
  $totals['admins'] = (int) ($r->fetch_assoc()['c'] ?? 0);
  $stmt->close();
}


// ✅ Count profiles that belong only to users (not admins)
$stmt = $conn->prepare("
  SELECT COUNT(*) AS c 
  FROM user_profile p
  JOIN users u ON p.user_id = u.id
  WHERE u.role = 'user'
");
if ($stmt) {
  $stmt->execute();
  $r = $stmt->get_result();
  $totals['profiles'] = (int) ($r->fetch_assoc()['c'] ?? 0);
  $stmt->close();
}

// recent users
$recentUsers = [];
$stmt = $conn->prepare("SELECT id, name, email, created_at FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 5");
if ($stmt) {
  $stmt->execute();
  $r = $stmt->get_result();
  while ($u = $r->fetch_assoc()) $recentUsers[] = $u;
  $stmt->close();
}

function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<?php include "includes/header.php"?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <style>
    .admin-wrap{max-width:1100px;margin:20px auto}
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px}
    .card{background:var(--card);padding:14px;border-radius:8px;box-shadow:var(--shadow)}
    table{width:100%;border-collapse:collapse}
    td,th{padding:8px;border-bottom:1px solid #f3f4f6}
    .muted{color:var(--muted)}
  </style>
</head>
<body>
  <div class="admin-wrap">
    <h1>Admin Dashboard</h1>
    <p style="margin-top:14px;"><a class="btn-outline" href="../dashboard.php">Go to user dashboard</a></p>
    <p class="muted">Welcome, <?php echo esc($_SESSION['admin_username'] ?? 'Admin'); ?>. This admin interface shows basic metrics and activity logs.</p>

    <div class="grid">
      <div class="card">
        <h3>Total users</h3>
        <div class="muted">Users: <strong><?php echo $totals['users']; ?></strong></div>
      </div>

      <div class="card">
        <h3>Total Admins</h3>
        <div class="muted">Admins: <strong><?php echo $totals['admins']; ?></strong></div>
      </div>

      <div class="card">
        <h3>Total user profiles</h3>
        <div class="muted">Profiles: <strong><?php echo $totals['profiles']; ?></strong></div>
      </div>
    </div>

      <div class="card" style="margin-bottom:12px">
        <h3>Recent Signups</h3>
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
          <tbody>
            <?php foreach($recentUsers as $u): ?>
              <tr>
                <td><?php echo esc($u['name']); ?></td>
                <td><?php echo esc($u['email']); ?></td>
                <td><?php echo esc($u['created_at']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
  </div>
</body>
</html>

<?php include "includes/footer.php"?>