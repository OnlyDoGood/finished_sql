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
  $stmt = $conn->prepare('SELECT age, weight, height, gender, activity_level, goal, created_at FROM user_profile WHERE user_id = ? LIMIT 1');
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

?>


  <!DOCTYPE html>
  <html lang="en">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard — Work-it-out</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <style>
    /* Minimal inline tweaks for the dashboard layout */
    .dashboard { display:flex; gap:24px; padding:20px; font-family:Arial,Helvetica,sans-serif; }
    aside.sidebar{ width:220px; background:#0f172a; color:#fff; padding:18px; border-radius:8px }
    aside.sidebar a{ color:#fff; display:block; margin:8px 0; text-decoration:none }
    main.main{ flex:1 }
    .profile-card, .stats-card, .actions-card{ background:#fff; padding:18px; border-radius:8px; box-shadow:0 6px 18px rgba(15,23,42,0.08); margin-bottom:18px }
    .profile-grid{ display:flex; gap:18px; align-items:center }
    .profile-grid img{ width:96px; height:96px; border-radius:50%; object-fit:cover }
    .small{ color:#6b7280; font-size:13px }
    .stat{ display:inline-block; width:140px; padding:12px; border-radius:6px; background:#f8fafc; text-align:center; margin-right:12px }
    .actions a{ margin-right:8px }
  </style>
</head>
<body>
  <div class="dashboard">
    <aside id="sidebar" class="sidebar" role="navigation" aria-label="Main navigation" aria-hidden="false">
      <button id="sidebarToggle" class="hamburger" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false">☰</button>
      <div style="text-align:center;margin-bottom:14px"><img src="assets/assets-junior/logo-transparent-png.png" style="width:140px" alt="logo"></div>
      <nav>
        <a href="dashboard.php"><svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 13h8V3H3v10zM3 21h8v-6H3v6zM13 21h8V11h-8v10zM13 3v6h8V3h-8z" fill="currentColor"/></svg>Overview</a>
        <a href="index.php"><svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3l9 8h-3v9h-12v-9H3l9-8z" fill="currentColor"/></svg>Home</a>

        <a href="schedule.php"><svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 10h5v5H7v-5zM3 5h18v14H3V5zm2-3v2h2V2h2v2h6V2h2v2h2v2H5V2z" fill="currentColor"/></svg>Schedule</a>

        <a href="team.php"><svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z" fill="currentColor"/></svg>Coaches</a>

        <a href="membership.php"><svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 7h20v13H2zM4 9v9h16V9H4zM6 3h12v3H6z" fill="currentColor"/></svg>Membership</a>

        <?php if (!empty($_SESSION['plan'])): $planClass = plan_class($_SESSION['plan']); ?>
          <a class="plan-badge plan-<?php echo $planClass; ?>" href="membership.php"><?php echo plan_icon_svg($_SESSION['plan']); ?><span class="plan-text">Plan: <?php echo htmlspecialchars($_SESSION['plan']); ?></span></a>
        <?php endif; ?>
        <a href="logout.php"><svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 13v-2H7V8l-5 4 5 4v-3zM20 3h-8v2h8v14h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z" fill="currentColor"/></svg>Logout</a>
      </nav>
     
    </aside>

    <main class="main">
      <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
        <div>
          <h1 style="margin:0">Hello, <?php echo $username; ?></h1>
          <div class="small">Welcome back — here's your snapshot for today</div>
        </div>
        <div style="text-align:right">
          <div class="small">Member since <?php echo $profile['created_at'] ?? '—'; ?></div>
          <div style="margin-top:8px">
            <button id="themeToggle" class="theme-toggle" aria-pressed="false" aria-label="Toggle color theme"><span class="dot" aria-hidden="true"></span>Theme</button>
          </div>
        </div>
      </header>

      <section class="profile-card" style="max-width:500px;">
        <div class="profile-grid" >
          <img src="assets/avatars/default.png" alt="avatar" onerror="this.style.display='none'" />
          <div>
            <h2 style="margin:0"><?php echo $username; ?></h2>
              <?php if ($profile): ?>
              <div class="small">Age: <span id="profile-age"><?php echo htmlspecialchars($profile['age']); ?></span> • Gender: <span id="profile-gender"><?php echo htmlspecialchars($profile['gender']); ?></span></div>
              <div class="small">Weight: <span id="profile-weight"><?php echo htmlspecialchars($profile['weight']); ?></span> kg • Height: <span id="profile-height"><?php echo htmlspecialchars($profile['height']); ?></span> cm</div>
              <div style="margin-top:8px">
                <?php if ($bmi !== null): ?>
                  <strong>BMI:</strong> <span id="profile-bmi"><?php echo $bmi; ?></span> — <span class="small" id="profile-bmi-category"><?php echo ($bmi < 18.5 ? 'Underweight' : ($bmi < 25 ? 'Normal' : ($bmi < 30 ? 'Overweight' : 'Obese'))); ?></span>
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

      <section style="display:flex; flex-direction:column; gap:18px;align-items:flex-start">
        <div style="flex:1">
          <div class="stats-card">
            <h3 style="margin-top:0">Daily Snapshot</h3>
            <div style="display:flex;align-items:center">
              <div class="stat">
                <div class="small">Calories</div>
                <div style="font-size:20px;font-weight:600"><span id="profile-calories"><?php echo $estCalories ? $estCalories . ' kcal' : '—'; ?></span></div>
              </div>
              <div class="stat">
                <div class="small">Workouts this week</div>
                <div style="font-size:20px;font-weight:600">0</div>
              </div>
              <div class="stat">
                <div class="small">Steps</div>
                <div style="font-size:20px;font-weight:600">0</div>
              </div>
            </div>
          </div>

          <div class="actions-card">
            <h3 style="margin-top:0">Quick Actions</h3>
            <div class="actions">
              <a class="btn" href="schedule.php">View Schedule</a>
              <a class="btn" href="profile-edit.php">Edit Profile</a>
            </div>
          </div>
        </div>

        <aside style="width:320px">
          <div class="profile-card">
            <h3 style="margin-top:0">Goals</h3>
            <p class="small"><?php echo htmlspecialchars($profile['goal'] ?? 'No goal set'); ?></p>
          </div>

          <div class="profile-card">
            <h3 style="margin-top:0">Recent Activity</h3>
            <p class="small">No recent activity to show.</p>
          </div>
        </aside>
      </section>

      <footer style="padding:18px;text-align:center;color:#6b7280;font-size:13px;margin-top:18px">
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
</html>
