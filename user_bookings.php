<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';

if (!isset($_SESSION['userid'])) {
  header('Location: login.php');
  exit();
}

// Helper functions for date/time formatting and status
function formatDate($date) {
    $timestamp = strtotime($date);
    return date('D, M j, Y', $timestamp);
}

function formatTime($time) {
    $timestamp = strtotime($time);
    return date('g:i A', $timestamp);
}

function getBookingStatus($date, $time) {
    $bookingTime = strtotime("$date $time");
    $now = time();
    
    if ($bookingTime < strtotime('today')) {
        return ['past', 'schedule_past', 'Past'];
    } elseif ($bookingTime < $now) {
        return ['completed', 'task_alt', 'Completed'];
    } elseif ($bookingTime < strtotime('+1 hour')) {
        return ['upcoming', 'pending', 'Starting soon'];
    } else {
        return ['scheduled', 'schedule', 'Scheduled'];
    }
}

$userId = (int) $_SESSION['userid'];

// Get status filter
$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$now = date('Y-m-d H:i:s');
$today = date('Y-m-d');

// Build WHERE clause
$where = "b.user_id = " . $userId;
switch($status) {
    case 'upcoming':
        $where .= " AND CONCAT(b.date, ' ', b.time) >= '$now'";
        break;
    case 'past':
        $where .= " AND CONCAT(b.date, ' ', b.time) < '$now'";
        break;
    case 'today':
        $where .= " AND b.date = '$today'";
        break;
}

// Get counts for summary
$counts = [];
$countQueries = [
    'upcoming' => "SELECT COUNT(*) as cnt FROM bookings b WHERE user_id = $userId AND CONCAT(date, ' ', time) >= '$now'",
    'past' => "SELECT COUNT(*) as cnt FROM bookings b WHERE user_id = $userId AND CONCAT(date, ' ', time) < '$now'",
    'today' => "SELECT COUNT(*) as cnt FROM bookings b WHERE user_id = $userId AND date = '$today'"
];
foreach ($countQueries as $key => $sql) {
    if ($result = $conn->query($sql)) {
        $row = $result->fetch_assoc();
        $counts[$key] = (int)$row['cnt'];
    }
}

$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$per_page = 10;
$offset = ($page-1)*$per_page;

// count filtered total
$cntRes = $conn->query("SELECT COUNT(*) AS cnt FROM bookings b WHERE $where");
$total = 0;
if ($cntRes) { $r = $cntRes->fetch_assoc(); $total = (int)($r['cnt'] ?? 0); }

$query = "SELECT b.id, b.coach_id, b.coach_name, b.date, b.time, b.created_at, c.name AS coach_db_name 
          FROM bookings b 
          LEFT JOIN coaches c ON c.id = b.coach_id 
          WHERE $where 
          ORDER BY b.date DESC, b.time DESC 
          LIMIT " . (int)$offset . "," . (int)$per_page;
$res = $conn->query($query);

include 'includes/bookingHeader.php';
?>

<div class="bookings-container">
  <div class="bookings-top">
    <div class="bookings-header">
      <h2>Your Bookings</h2>
      <div class="booking-stats">
        <a href="?status=upcoming" class="stat-link<?php echo $status === 'upcoming' ? ' active' : ''; ?>">
          <span class="count"><?php echo $counts['upcoming']; ?></span> Upcoming
        </a>
        <a href="?status=today" class="stat-link<?php echo $status === 'today' ? ' active' : ''; ?>">
          <span class="count"><?php echo $counts['today']; ?></span> Today
        </a>
        <a href="?status=past" class="stat-link<?php echo $status === 'past' ? ' active' : ''; ?>">
          <span class="count"><?php echo $counts['past']; ?></span> Past
        </a>
        <a href="?status=all" class="stat-link<?php echo $status === 'all' ? ' active' : ''; ?>">
          View All
        </a>
      </div>
    </div>
    <div class="bookings-actions">
      <p class="back-link"><a class="btn btn-outline" href="dashboard.php"><span class="material-icons">arrow_back</span> Back to Dashboard</a></p>
    </div>
  </div>
  <?php if (!empty($_SESSION['booking_success'])): ?><div class="message success"><?php echo htmlspecialchars($_SESSION['booking_success']); unset($_SESSION['booking_success']); ?></div><?php endif; ?>
  <?php if (!empty($_SESSION['booking_error'])): ?><div class="message error"><?php echo htmlspecialchars($_SESSION['booking_error']); unset($_SESSION['booking_error']); ?></div><?php endif; ?>

  <table class="bookings-table">
    <thead><tr><th>Id</th><th>Type</th><th>Name</th><th>Date</th><th>Time</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
      <?php if ($res && $res->num_rows>0) {
        while ($row = $res->fetch_assoc()) {
          $isCoach = !empty($row['coach_id']) && (int)$row['coach_id']>0;
          $name = $row['coach_db_name'] ?: $row['coach_name'];
          ?>
          <tr>
            <td data-label="ID"><?php echo htmlspecialchars($row['id']); ?></td>
            <td data-label="Type">
              <div class="booking-type<?php echo $isCoach ? '' : ' is-class'; ?>">
                <span class="material-icons"><?php echo $isCoach ? 'person' : 'fitness_center'; ?></span>
                <?php echo $isCoach ? 'Coach session' : 'Class'; ?>
              </div>
              <?php 
              list($statusClass, $statusIcon, $statusText) = getBookingStatus($row['date'], $row['time']);
              ?>
              <div class="booking-status <?php echo $statusClass; ?>">
                <span class="material-icons"><?php echo $statusIcon; ?></span>
                <?php echo $statusText; ?>
              </div>
            </td>
            <td data-label="Name"><?php echo htmlspecialchars($name); ?></td>
            <td data-label="Date"><?php echo formatDate($row['date']); ?></td>
            <td data-label="Time"><?php echo formatTime($row['time']); ?></td>
            <td data-label="Created">
              <div class="created-date">
                <span class="date"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></span>
                <span class="time"><?php echo date('g:i A', strtotime($row['created_at'])); ?></span>
              </div>
            </td>
            <td data-label="Action">
              <div class="action-buttons">
                <?php if (strtotime($row['date'] . ' ' . $row['time']) >= time()): 
                  $calendarTitle = urlencode(($isCoach ? 'Coach: ' : 'Class: ') . $name);
                  $calendarStart = urlencode(date('Ymd\THis', strtotime($row['date'] . ' ' . $row['time'])));
                  $calendarEnd = urlencode(date('Ymd\THis', strtotime($row['date'] . ' ' . $row['time'] . ' +1 hour')));
                  $calendarUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text=$calendarTitle&dates=$calendarStart/$calendarEnd&details=" . urlencode("Booking at Work-it-out");
                ?>
                <a href="<?php echo $calendarUrl; ?>" target="_blank" class="btn-calendar" title="Add to Google Calendar">
                  <span class="material-icons">event</span>
                  <span class="btn-text">Calendar</span>
                </a>
                <?php endif; ?>
                <?php if (strtotime($row['date'] . ' ' . $row['time']) >= time()): ?>
                <form method="post" action="cancel_booking.php" style="display:inline-block" onsubmit="return confirm('Cancel this booking?');">
                  <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                  <button class="btn" type="submit">Cancel</button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php
        }
      } else { ?>
        <tr><td colspan="7">No bookings found</td></tr>
      <?php } ?>
    </tbody>
  </table>

  <?php
  $total_pages = (int) ceil($total / $per_page);
  if ($total_pages > 1) {
    echo '<nav><ul class="pagination">';
    if ($page>1) echo '<li class="page-item"><a class="page-link" href="?page='.($page-1).'">&laquo; Prev</a></li>';
    echo '<li class="page-item disabled"><span class="page-link">Page '.$page.' of '.$total_pages.'</span></li>';
    if ($page<$total_pages) echo '<li class="page-item"><a class="page-link" href="?page='.($page+1).'">Next &raquo;</a></li>';
    echo '</ul></nav>';
  }
  ?>

</div>

<?php include 'includes/footer-2.php'; ?>
