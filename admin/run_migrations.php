<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Require admin session
if (empty($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit();
}

// Ensure a CSRF token
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(16));
}

$output = null;
$exitCode = null;
// include DB so we can verify admin password before running migrations
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $token = $_POST['csrf_token'] ?? '';
  if (!hash_equals($_SESSION['admin_csrf_token'], $token)) {
    $output = "Invalid CSRF token.";
    $exitCode = 1;
  } else {
    // Require admin password confirmation for extra safety
    $confirm = $_POST['confirm_password'] ?? '';
    if (empty($confirm)) {
      $output = "Please confirm your admin password to run migrations.";
      $exitCode = 1;
    } else {
      $adminId = (int)($_SESSION['admin_id'] ?? 0);
      $stmt = $conn->prepare('SELECT password FROM users WHERE id = ? AND role = "admin" LIMIT 1');
      if ($stmt) {
        $stmt->bind_param('i', $adminId);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
          $row = $res->fetch_assoc();
          if (!password_verify($confirm, $row['password'])) {
            $output = "Password confirmation failed.";
            $exitCode = 1;
          }
        } else {
          $output = "Admin user not found or not authorized.";
          $exitCode = 1;
        }
        if ($res) $res->free();
        $stmt->close();
      } else {
        $output = "Internal error validating admin credentials.";
        $exitCode = 1;
      }
    }

    // If no errors so far, run migrations
    if ($exitCode !== 1) {
      $projectRoot = realpath(__DIR__ . '/..');
      $php = defined('PHP_BINARY') ? PHP_BINARY : 'php';
      $cmd = 'cd ' . escapeshellarg($projectRoot) . ' && ' . escapeshellcmd($php) . ' migrations/run_all.php 2>&1';
      exec($cmd, $lines, $exitCode);
      $output = implode("\n", $lines);
    }
  }
}

include 'includes/header.php';
?>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h4>Run Migrations</h4>
        </div>
        <div class="card-body">
          <p class="small">This page lets administrators run the project's PHP migrations. Running migrations from the web requires the PHP CLI be available to the webserver user.</p>
          <?php if ($output !== null): ?>
            <h6>Output (exit code: <?php echo (int)$exitCode; ?>)</h6>
            <pre style="background:#111;color:#e6e6e6;padding:12px;border-radius:6px;white-space:pre-wrap"><?php echo htmlspecialchars($output); ?></pre>
          <?php endif; ?>

          <form method="post" onsubmit="return confirm('Run all migrations now? This may modify the database.');">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token']); ?>">
            <div class="mb-3">
              <label>Confirm Admin Password</label>
              <input type="password" name="confirm_password" class="form-control" required placeholder="Enter your admin password to confirm">
              <small class="text-muted">This extra confirmation helps prevent accidental or unauthorized migration runs.</small>
            </div>
            <button class="btn btn-primary" type="submit">Run Migrations</button>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php include 'includes/footer.php';
