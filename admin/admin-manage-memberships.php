<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once '../config/function.php'; // DB connection & functions

// Only allow admins
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit();
}

// Handle payment status update
if (isset($_POST['updatePayment'])) {
  $membershipId = (int)($_POST['membership_id'] ?? 0);
  $newStatus = $_POST['payment_status'] ?? '';

  if ($membershipId && in_array($newStatus, ['pending', 'succeeded', 'failed'])) {
    $stmt = $conn->prepare("UPDATE memberships SET payment_status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $membershipId);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success_message'] = "Payment status updated successfully!";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
  }
}

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get total membership records
$totalMemberships = 0;
$stmtCount = $conn->prepare("SELECT COUNT(*) AS c FROM memberships");
$stmtCount->execute();
$resCount = $stmtCount->get_result();
$totalMemberships = (int)($resCount->fetch_assoc()['c'] ?? 0);
$stmtCount->close();

$totalPages = ceil($totalMemberships / $limit);

// Fetch memberships for current page
$memberships = [];
$stmt = $conn->prepare("SELECT id, full_name, email, plan, duration, amount, payment_status, created_at FROM memberships ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $memberships[] = $row;
}
$stmt->close();

function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

?>
<?php include "includes/header.php"; ?>

<style>
  /* Table general styles */
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-family: Arial, sans-serif;
  }

  /* Table header */
  table th {
    background-color: #007bff;
    color: #fff;
    text-align: left;
    padding: 12px 15px;
    font-weight: bold;
    border-bottom: 2px solid #0056b3;
  }

  /* Table body cells */
  table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    vertical-align: middle;
  }

  /* Stripe effect */
  table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  /* Hover effect */
  table tbody tr:hover {
    background-color: #f1f1f1;
  }

  /* Form inside table */
  table td form {
    display: flex;
    align-items: center;
    gap: 8px; /* more spacing */
  }

  /* Select styling */
  table td form select {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-weight: bold;
  }

  /* Update button styling */
  table td form button {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    background: #007bff;
    color: #fff;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
  }

  table td form button:hover {
    background: #0056b3;
  }

  /* Make table responsive on smaller screens */
  @media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
      display: block;
    }
    table thead {
      display: none;
    }
    table tbody tr {
      margin-bottom: 15px;
      border-bottom: 2px solid #ddd;
    }
    table tbody td {
      display: flex;
      justify-content: space-between;
      padding: 10px;
      border-bottom: 1px solid #eee;
    }
    table tbody td::before {
      content: attr(data-label);
      font-weight: bold;
      flex-basis: 40%;
    }
  }

  .pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin: 20px 0;
    flex-wrap: wrap;
    font-family: Arial, sans-serif;
  }

  .pagination a {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    color: #007bff;
    font-weight: bold;
    border: 1px solid #007bff;
    transition: all 0.3s ease;
  }

  .pagination a:hover {
    background-color: #007bff;
    color: #fff;
  }

  .pagination a.active,
  .pagination a[style*="font-weight:bold"] {
    background-color: #007bff;
    color: #fff;
    cursor: default;
    pointer-events: none;
  }

  .pagination a.disabled {
    color: #aaa;
    border-color: #ccc;
    cursor: not-allowed;
    pointer-events: none;
  }
</style>

<div class="admin-wrap">
  <h1>User Memberships</h1>
  <p class="muted">Manage all users who purchased memberships.</p>

  <?php if(!empty($_SESSION['success_message'])): ?>
    <div class="alert alert-success"><?= esc($_SESSION['success_message']); ?></div>
    <?php unset($_SESSION['success_message']); ?>
  <?php endif; ?>

  <?php if(empty($memberships)): ?>
    <p class="muted">No membership records found.</p>
  <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Plan</th>
            <th>Duration</th>
            <th>Amount</th>
            <th>Payment Status</th>
            <th>Joined At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($memberships as $m): ?>
          <tr>
            <td>Username: <?= esc($m['full_name']); ?></td>
            <td>Email: <?= esc($m['email']); ?></td>
            <td>Plan: <?= esc($m['plan']); ?></td>
            <td>Duration<?= esc($m['duration']); ?></td>
            <td>$<?= esc(number_format($m['amount'], 2)); ?></td>
            <td><?= esc(ucfirst($m['payment_status'])); ?></td>
            <td><?= esc($m['created_at']); ?></td>
            <td>
              <form method="post" style="display:flex; align-items:center; gap:5px;">
                <input type="hidden" name="membership_id" value="<?= esc($m['id']); ?>">
                
                <!-- Styled select -->
                <select name="payment_status" required 
                  style="padding:6px 10px; border-radius:6px; border:1px solid #ccc; font-weight:bold; 
                    <?php
                      if($m['payment_status']=='pending') echo 'background:#fce4e4; color:#d9534f;';
                      elseif($m['payment_status']=='succeeded') echo 'background:#e4fce4; color:#28a745;';
                      elseif($m['payment_status']=='failed') echo 'background:#fff4e4; color:#ff8800;';
                    ?>"
                    >
                    <option value="pending" <?= $m['payment_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="succeeded" <?= $m['payment_status'] === 'succeeded' ? 'selected' : '' ?>>Succeeded</option>
                    <option value="failed" <?= $m['payment_status'] === 'failed' ? 'selected' : '' ?>>Failed</option>
                </select>

                  <!-- Styled button -->
                <button type="submit" name="updatePayment" 
                  style="padding:6px 12px; border:none; border-radius:6px; background:#007bff; color:#fff; cursor:pointer;
                  font-weight:bold; transition:0.3s;">
                Update
                </button>
              </form>
              </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
      </table>

      <!-- Pagination links -->
      <div class="pagination">
        <?php if($page > 1): ?>
            <a href="?page=<?= $page-1 ?>">&laquo; Prev</a>
        <?php endif; ?>
        <?php for($p=1; $p<=$totalPages; $p++): ?>
            <a href="?page=<?= $p ?>" <?= $p==$page ? 'style="font-weight:bold"' : '' ?>><?= $p ?></a>
        <?php endfor; ?>
        <?php if($page < $totalPages): ?>
            <a href="?page=<?= $page+1 ?>">Next &raquo;</a>
        <?php endif; ?>
      </div>
  <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
