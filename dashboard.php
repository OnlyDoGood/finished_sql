<?php
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  // If user is not logged in, send back to index (login)
   if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit();
   }

  // ===== PAYMENT STATUS CHECK =====
  require_once 'config/db.php'; // your DB connection

  // $userid = (int) $_SESSION['userid'];
  // $email  = $_SESSION['email'] ?? '';

  // $membershipStatus = null;
  // $stmt = $conn->prepare("SELECT payment_status FROM memberships WHERE email = ? ORDER BY created_at DESC LIMIT 1");
  // if ($stmt) {
  //   $stmt->bind_param("s", $email);
  //   $stmt->execute();
  //   $res = $stmt->get_result();
  //   if ($res && $res->num_rows === 1) {
  //     $membershipStatus = $res->fetch_assoc()['payment_status'];
  //   }
  //   $stmt->close();
  // }

  // // Block access if payment failed or pending
  // if (!$membershipStatus || $membershipStatus === 'failed' || $membershipStatus === 'pending') {
  //   $_SESSION['error_message'] = "Your membership payment is not active. Please contact support or complete your payment.";
  //   header("Location: login.php");
  //   exit();
  // }
  // ===== END PAYMENT STATUS CHECK =====

  // Enforce membership plan selection; redirects to membershipForm.php if missing
  require_once 'includes/plan_guard.php';

  $userId = (int) $_SESSION['userid'];
  $username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'User';

  // include shared plan helpers
  require_once 'includes/plan_helpers.php';

  // Fetch profile if it exists
  $profile = null;
  $bmi = null;
  $estCalories = null; // placeholder estimation
  // Attempt to load coaches from DB (fallback to built-in list if DB unavailable or empty)
  $coaches = [];
  $hasCoachesTable = false;
  // Check if the coaches table exists first to avoid fatal mysqli exceptions
  $check = $conn->query("SHOW TABLES LIKE 'coaches'");
  if ($check && $check->num_rows > 0) {
    $hasCoachesTable = true;
  }
  if ($hasCoachesTable) {
    // Use query instead of prepare to avoid exceptions on some mysqli configurations
    $res_coach = $conn->query('SELECT id, name FROM coaches ORDER BY name ASC');
    if ($res_coach) {
      while ($r = $res_coach->fetch_assoc()) { $coaches[] = $r; }
      $res_coach->free();
    }
  }
  // Fallback if no coaches found or table missing
  if (empty($coaches)) {
    $coaches = [
      ['id' => 1, 'name' => 'Odogwu'],
      ['id' => 2, 'name' => 'Habeeb'],
      ['id' => 3, 'name' => 'Nifex']
    ];
  }

  // Ensure a basic CSRF token for the booking form
  if (session_status() == PHP_SESSION_NONE) session_start();
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
  }
  // fetch the most recent profile row for this user (in case multiple rows exist)
  $stmt = $conn->prepare('SELECT age, weight, height, gender, activity_level, goal, created_at FROM user_profile WHERE user_id = ? ORDER BY created_at DESC LIMIT 1');
  if ($stmt) {
    $stmt->bind_param('i', $userId);
    if ($stmt->execute()) { 
      $res = $stmt->get_result();
      if ($res && $res->num_rows === 1) {
        $profile = $res->fetch_assoc();
        // compute BMI if weight & height present (height in cm)
        if (!empty($profile['weight']) && !empty($profile['height'])) {
          $w = (float) $profile['weight'];
          $h = (float) $profile['height'] / 100.0; // convert to meters
          if ($h > 0) $bmi = round($w / ($h * $h), 1);
        }
        // simple TDEE-like placeholder (very rough)
        if (!empty($profile['weight']) && !empty($profile['height']) && !empty($profile['age'])) {
          $age = (int) $profile['age'];
          $weight = (float) $profile['weight'];
          $height = (float) $profile['height'];
          // Mifflin-St Jeor estimate (assume male for demo) — this is just a placeholder
          $estCalories = (int) ((10 * $weight) + (6.25 * $height) - (5 * $age) + 5);
          // adjust for activity level roughly
          $activity = strtolower($profile['activity_level'] ?? 'sedentary');
          if (strpos($activity, 'light') !== false) $estCalories = (int) ($estCalories * 1.375);
          else if (strpos($activity, 'moderate') !== false) $estCalories = (int) ($estCalories * 1.55);
          else if (strpos($activity, 'very') !== false) $estCalories = (int) ($estCalories * 1.725);
          else if (strpos($activity, 'extra') !== false) $estCalories = (int) ($estCalories * 1.9);
          else $estCalories = (int) ($estCalories * 1.2);
        }
      }
      $res->free();
    }
    $stmt->close();
  }

  // Debug: Check if user exists in users table
  $userExists = false;
  $stmt = $conn->prepare("SELECT id, email, created_at FROM users WHERE email = ? LIMIT 1");
  if ($stmt) {
    $stmt->bind_param('s', $_SESSION['email']);
    if ($stmt->execute()) {
      $res = $stmt->get_result();
      $userExists = ($res && $res->num_rows === 1);
      $res->free();
    }
    $stmt->close();
  }

  // Fetch goals from users table for display in dashboard (if present)
  $userGoals = null;
  if ($userExists) {
    $gstmt = $conn->prepare('SELECT fitness_goals, weight_goal, target_date FROM users WHERE id = ? LIMIT 1');
    if ($gstmt) {
      $gstmt->bind_param('i', $userId);
      if ($gstmt->execute()) {
        $gres = $gstmt->get_result();
        if ($gres && $gres->num_rows === 1) {
          $userGoals = $gres->fetch_assoc();
        }
        if ($gres) $gres->free();
      }
      $gstmt->close();
    }
  }

?>


  <!DOCTYPE html>
  <html lang="en">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard — Work-it-out</title>
  <link rel="stylesheet" href="dashboard.css">
 
</head>
<body>
  <div class="dashboard ">
    <aside id="sidebar" class="sidebar " role="navigation" aria-label="Main navigation" aria-hidden="false">
      <div class="logo-container"><img style="width: 200px;" src="assets/assets-junior/logo-transparent-png.png" class="logo-image" alt="logo"></div>
      <nav>
        <a href="dashboard.php"><svg class="icon" width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 13h8V3H3v10zM3 21h8v-6H3v6zM13 21h8V11h-8v10zM13 3v6h8V3h-8z" fill="currentColor"/></svg>Overview</a>
        <a href="index.php"><svg class="icon" width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3l9 8h-3v9h-12v-9H3l9-8z" fill="currentColor"/></svg>Home</a>

        <a href="schedule.php"><svg class="icon" width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 10h5v5H7v-5zM3 5h18v14H3V5zm2-3v2h2V2h2v2h6V2h2v2h2v2H5V2z" fill="currentColor"/></svg>Schedule</a>

        <a href="team.php"><svg class="icon" width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z" fill="currentColor"/></svg>Coaches</a>

        <a href="membership.php"><svg class="icon" width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 7h20v13H2zM4 9v9h16V9H4zM6 3h12v3H6z" fill="currentColor"/></svg>Membership</a>

        <a href="goals.php"><svg class="icon" width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" fill="currentColor"/></svg>Goals</a>

        <?php if (!empty($_SESSION['plan'])): $planClass = plan_class($_SESSION['plan']); ?>
          <a class="plan-badge plan-<?php echo $planClass; ?>" href="membership.php"><?php echo plan_icon_svg($_SESSION['plan']); ?><span class="plan-text">Plan: <?php echo htmlspecialchars($_SESSION['plan']); ?></span></a>
        <?php endif; ?>
        <a href="logout.php"><svg class="icon" width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 13v-2H7V8l-5 4 5 4v-3zM20 3h-8v2h8v14h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z" fill="currentColor"/></svg>Logout</a>
      </nav>
     
    </aside>

    <main class="main">
      <header class="header-content">
         <button id="sidebarToggle" class="hamburger" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false">☰</button>
        <div>
          <h1 class="heading">Hello, <?php echo $username; ?></h1>
          <div class="small">Welcome back — here's your snapshot for today</div>
          <?php if (!empty($_SESSION['profile_success'])): ?>
            <div class="profile-success" style="color:#064e3b;margin-top:8px;font-weight:600"><?php echo htmlspecialchars($_SESSION['profile_success']); unset($_SESSION['profile_success']); ?></div>
          <?php endif; ?>
        </div>
        <div class="header-right">
          <div class="small">Member since <?php echo $profile['created_at'] ?? '—'; ?></div>
          <div class="header-actions">
            <button id="themeToggle" class="theme-toggle" aria-pressed="false" aria-label="Toggle color theme"><span class="dot" aria-hidden="true"></span>Theme</button>
          </div>
        </div>
      </header>

      <section class="profile-card" style="max-width:500px;">
        <div class="profile-grid" >
          <img src="assets/avatars/default.png" alt="avatar" onerror="this.style.display='none'" />
          <div>
            <h2 class="heading"><?php echo $username; ?></h2>
              <?php if ($profile): ?>
              <div class="small">Age: <span id="profile-age"><?php echo htmlspecialchars($profile['age']); ?></span> • Gender: <span id="profile-gender"><?php echo htmlspecialchars($profile['gender']); ?></span></div>
              <div class="small">Weight: <span id="profile-weight"><?php echo htmlspecialchars($profile['weight']); ?></span> kg • Height: <span id="profile-height"><?php echo htmlspecialchars($profile['height']); ?></span> cm</div>
              <div class="mt-8">
                <?php if ($bmi !== null): ?>
                  <strong class="heading">BMI:</strong> <span class="heading" id="profile-bmi"><?php echo $bmi; ?></span> — <span class="small" id="profile-bmi-category"><?php echo ($bmi < 18.5 ? 'Underweight' : ($bmi < 25 ? 'Normal' : ($bmi < 30 ? 'Overweight' : 'Obese'))); ?></span>
                <?php else: ?>
                  <span class="small">Complete your profile to see BMI</span>
                <?php endif; ?>
              </div>
            <?php else: ?>
              <div class="small">You haven't completed your profile yet. <a href="profile-edit.php">Complete it now</a></div>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <section class="flex-section">
        <div class="flex-grow">
          <div class="stats-card">
            <h3 style="margin-top:0">Daily Snapshot</h3>
            <div class="stats-container">
              <div class="stat">
                <div class="small">Calories</div>
                <div class="stat-value"><span id="profile-calories"><?php echo $estCalories ? $estCalories . ' kcal' : '—'; ?></span></div>
              </div>
              <div class="stat">
                <div class="small">Workouts this week</div>
                <div class="stat-value">0</div>
              </div>
              <div class="stat">
                <div class="small">Steps</div>
                <div class="stat-value">0</div>
              </div>
            </div>
          </div>

          <div class="actions-card">
            <h3 style="margin-top:0;margin-bottom:30px;">Quick Actions</h3>
            <div class="actions">
              <a class="btn" href="schedule.php">View Schedule</a>
              <a class="btn" href="profile-edit.php">Edit Profile</a>
            </div>
          </div>

          <div class="profile-card booking-card">
            <h3 style="margin-top:0">Schedule with a Coach</h3>
            <?php if (!empty($_SESSION['booking_success'])): ?>
              <div style="color:var(--success);font-weight:600;margin-bottom:8px"><?php echo htmlspecialchars($_SESSION['booking_success']); unset($_SESSION['booking_success']); ?></div>
            <?php endif; ?>
            <?php if (!empty($_SESSION['booking_error'])): ?>
              <div style="color:var(--error);font-weight:600;margin-bottom:8px"><?php echo htmlspecialchars($_SESSION['booking_error']); unset($_SESSION['booking_error']); ?></div>
            <?php endif; ?>

            <form id="coachBookingForm" action="book_coach.php" method="post">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
              <label class="small">Coach<br>
                <select name="coach_id" required>
                  <option value="">-- Select coach --</option>
                  <?php foreach ($coaches as $c): ?>
                    <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </label>
              <div style="height:8px"></div>
              <label class="small">Date<br>
                <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
              </label>
              <div style="height:8px"></div>
              <label class="small">Time<br>
                <input type="time" name="time" required>
              </label>
              <div style="height:12px"></div>
              <button class="btn" type="submit">Book Session</button>
            </form>
          </div>
        </div>

        <aside class="aside-fixed">
          <div class="profile-card">
              <h3 style="margin-top:0">Goals</h3>
              <?php if (!empty($userGoals) && !empty($userGoals['fitness_goals'])): ?>
                <p class="small"><?php echo htmlspecialchars($userGoals['fitness_goals']); ?></p>
              <?php else: ?>
                <p class="small">No goal set. <a href="goals.php">Set goals</a></p>
              <?php endif; ?>
              <?php if (!empty($userGoals) && (!empty($userGoals['weight_goal']) || !empty($userGoals['target_date']))): ?>
                <div class="small" style="margin-top:8px">
                  <?php if (!empty($userGoals['weight_goal'])): ?>
                    Target weight: <strong><?php echo htmlspecialchars($userGoals['weight_goal']); ?> kg</strong>
                  <?php endif; ?>
                  <?php if (!empty($userGoals['target_date'])): ?>
                    — by <?php echo date('M j, Y', strtotime($userGoals['target_date'])); ?>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>

          <div class="profile-card">
            <h3 style="margin-top:0">Recent Activity</h3>
            <?php
              // Fetch recent bookings for this user (last 5)
              $recentBookings = [];
              $stmtB = $conn->prepare('SELECT b.id, b.coach_id, b.coach_name, b.date, b.time, b.created_at, c.name AS coach_db_name FROM bookings b LEFT JOIN coaches c ON c.id = b.coach_id WHERE b.user_id = ? ORDER BY b.date DESC, b.time DESC, b.created_at DESC LIMIT 5');
              if ($stmtB) {
                $stmtB->bind_param('i', $userId);
                if ($stmtB->execute()) {
                  $resB = $stmtB->get_result();
                  if ($resB) {
                    while ($r = $resB->fetch_assoc()) { $recentBookings[] = $r; }
                    $resB->free();
                  }
                }
                $stmtB->close();
              }

              if (!empty($recentBookings)):
            ?>
              <div class="recent-activity">
                <?php foreach ($recentBookings as $b): ?>
                  <?php
                    $isCoach = !empty($b['coach_id']) && (int)$b['coach_id'] > 0;
                    $label = $isCoach ? 'Coach session' : 'Class booking';
                    $name = $b['coach_db_name'] ?: $b['coach_name'];
                    $displayDate = $b['date'] ? date('M j, Y', strtotime($b['date'])) : ($b['created_at'] ? date('M j, Y', strtotime($b['created_at'])) : '—');
                    $displayTime = $b['time'] ? substr($b['time'],0,5) : '';
                  ?>
                  <div class="booking-item">
                    <div class="booking-left">
                      <span class="booking-icon <?php echo $isCoach ? 'coach' : 'class'; ?>" aria-hidden="true"></span>
                      <div style="margin-left:10px">
                        <div class="booking-type"><?php echo htmlspecialchars($label); ?></div>
                        <div class="booking-name"><?php echo htmlspecialchars($name); ?></div>
                      </div>
                    </div>
                    <div class="booking-right">
                      <div class="booking-datetime"><?php echo htmlspecialchars($displayDate . ($displayTime ? ' • ' . $displayTime : '')); ?></div>
                      <div class="booking-actions" style="margin-top:6px">
                        <a class="btn btn-outline-primary btn-sm" href="user_bookings.php?view=<?php echo (int)$b['id']; ?>">View</a>
                        <form method="post" action="cancel_booking.php" class="cancel-booking-form" style="display:inline-block;margin-left:6px">
                          <input type="hidden" name="id" value="<?php echo (int)$b['id']; ?>">
                          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                        </form>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="small">No recent activity to show.</p>
            <?php endif; ?>
          </div>
        </aside>
      </section>

      <footer class="site-footer">
        &copy; 2025 Work-it-out Fitness & Wellness
      </footer>
    </main>
  </div>

</body>
<script src="assets/js/sidebar.js"></script>
<script>
// Listen for profile updates broadcast by profile_edit via localStorage or custom event
window.addEventListener('workitout:profile:updated', function(e){
  try { updateProfileUI(e.detail); } catch(e){}
});
window.addEventListener('storage', function(e){
  if (e.key === 'workitout.profile.updated' && e.newValue) {
    try { updateProfileUI(JSON.parse(e.newValue)); } catch(e){}
  }
});
function updateProfileUI(p){
  if (!p) return;
  if (p.age !== undefined) document.getElementById('profile-age') && (document.getElementById('profile-age').textContent = p.age);
  if (p.gender !== undefined) document.getElementById('profile-gender') && (document.getElementById('profile-gender').textContent = p.gender);
  if (p.weight !== undefined) document.getElementById('profile-weight') && (document.getElementById('profile-weight').textContent = p.weight);
  if (p.height !== undefined) document.getElementById('profile-height') && (document.getElementById('profile-height').textContent = p.height);
  // Recompute simple BMI and category
  var w = parseFloat(p.weight) || 0;
  var h = (parseFloat(p.height) || 0) / 100.0;
  var bmiNode = document.getElementById('profile-bmi');
  var catNode = document.getElementById('profile-bmi-category');
  if (bmiNode && h>0) {
    var bmi = Math.round((w / (h*h)) * 10)/10;
    bmiNode.textContent = bmi;
    var cat = (bmi < 18.5 ? 'Underweight' : (bmi < 25 ? 'Normal' : (bmi < 30 ? 'Overweight' : 'Obese')));
    if (catNode) catNode.textContent = cat;
  }
  // Recompute the rough calories estimate (same formula as server-side placeholder)
  var calNode = document.getElementById('profile-calories');
  if (calNode && p.age && p.weight && p.height) {
    var age = parseInt(p.age,10) || 30;
    var weight = parseFloat(p.weight) || 70;
    var height = parseFloat(p.height) || 170;
    var est = Math.round((10 * weight) + (6.25 * height) - (5 * age) + 5);
    var activity = (p.activity_level || '').toLowerCase();
    if (activity.indexOf('light') !== -1) est = Math.round(est * 1.375);
    else if (activity.indexOf('moderate') !== -1) est = Math.round(est * 1.55);
    else if (activity.indexOf('very') !== -1) est = Math.round(est * 1.725);
    else if (activity.indexOf('extra') !== -1) est = Math.round(est * 1.9);
    else est = Math.round(est * 1.2);
    calNode.textContent = est + ' kcal';
  }
}

</script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</html>