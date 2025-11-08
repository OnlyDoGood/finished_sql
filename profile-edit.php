<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['userid'])) {
  header('Location: login.php');
  exit();
}

// Enforce membership plan selection
//require_once 'includes/plan_guard.php';

require_once 'config/db.php';

$userId = (int) $_SESSION['userid'];
$profile = null;
$stmt = $conn->prepare('SELECT age, weight, height, gender, activity_level, goal FROM user_profile WHERE user_id = ? LIMIT 1');
if ($stmt) {
  $stmt->bind_param('i', $userId);
  if ($stmt->execute()) {
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) $profile = $res->fetch_assoc();
    if ($res) $res->free();
  }
  $stmt->close();
}

function v($k, $default=''){
  global $profile;
  return isset($profile[$k]) ? htmlspecialchars($profile[$k], ENT_QUOTES, 'UTF-8') : $default;
}
?>

<!-- <?php include "includes/header.php"; ?> -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Profile</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <style>
    .form-wrap{max-width:680px;margin:20px auto;padding:18px;background:#fff;border-radius:8px}
    .form-row{display:flex;gap:12px;margin-bottom:10px}
    .form-row label{width:140px;font-weight:600}
    .form-row input,.form-row select{flex:1;padding:8px;border:1px solid #e5e7eb;border-radius:6px}
    .actions{margin-top:12px}
    .btn{background:#0ea5a4;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none}
    .btn-outline{border:1px solid #0ea5a4;color:#0ea5a4;padding:8px 12px;border-radius:6px;text-decoration:none}
  </style>
</head>
<body>
  <div class="form-wrap">
    <h2>Edit Profile</h2>
    <?php if (!empty($_SESSION['profile_error'])): ?>
      <div class="error-msg" style="color:#7f1d1d;margin-bottom:12px"><?php echo htmlspecialchars($_SESSION['profile_error']); unset($_SESSION['profile_error']); ?></div>
    <?php endif;?>
    <?php if (!empty($_SESSION['profile_success'])): ?>
      <div class="success-msg" style="color:#064e3b;margin-bottom:12px"><?php echo htmlspecialchars($_SESSION['profile_success']); unset($_SESSION['profile_success']); ?></div>
    <?php endif;?>
  <form action="userProfile-code.php" method="post">
      <div class="form-row">
        <label for="age">Age</label>
        <input id="age" name="age" type="number" min="10" max="120" value="<?php echo v('age'); ?>" required>
      </div>

      <div class="form-row">
        <label for="weight">Weight (kg)</label>
        <input id="weight" name="weight" type="number" step="0.1" value="<?php echo v('weight'); ?>" required>
      </div>

      <div class="form-row">
        <label for="height">Height (cm)</label>
        <input id="height" name="height" type="number" step="0.1" value="<?php echo v('height'); ?>" required>
      </div>

      <div class="form-row">
        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
          <option value="">Select</option>
          <option value="Male" <?php echo (v('gender')==='Male')? 'selected':''; ?>>Male</option>
          <option value="Female" <?php echo (v('gender')==='Female')? 'selected':''; ?>>Female</option>
          <option value="Other" <?php echo (v('gender')==='Other')? 'selected':''; ?>>Other</option>
        </select>
      </div>

      <div class="form-row">
        <label for="activity_level">Activity Level</label>
        <select id="activity_level" name="activity_level" required>
          <option value="">Select</option>
          <option <?php echo (v('activity_level')==='Sedentary')? 'selected':''; ?> value="Sedentary">Sedentary</option>
          <option <?php echo (v('activity_level')==='Lightly active')? 'selected':''; ?> value="Lightly active">Lightly active</option>
          <option <?php echo (v('activity_level')==='Moderately active')? 'selected':''; ?> value="Moderately active">Moderately active</option>
          <option <?php echo (v('activity_level')==='Very active')? 'selected':''; ?> value="Very active">Very active</option>
          <option <?php echo (v('activity_level')==='Extra active')? 'selected':''; ?> value="Extra active">Extra active</option>
        </select>
      </div>

      <div class="form-row">
        <label for="goal">Goal</label>
        <select id="goal" name="goal" required>
          <option value="">Select</option>
          <option value="Lose Weight" <?php echo (v('goal')==='Lose Weight')? 'selected':''; ?>>Lose Weight</option>
          <option value="Maintain Weight" <?php echo (v('goal')==='Maintain Weight')? 'selected':''; ?>>Maintain Weight</option>
          <option value="Gain Weight" <?php echo (v('goal')==='Gain Weight')? 'selected':''; ?>>Gain Weight</option>
        </select>
      </div>

      <div class="actions">
        <button class="btn" type="submit" name="profile">Save Profile</button>
        <a class="btn-outline" href="dashboard.php">Back</a>
      </div>
    </form>
  </div>
      <script src="assets/js/profile-edit.js"></script>
</body>
</html>
