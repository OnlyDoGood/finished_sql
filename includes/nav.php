<?php
// NOTE: pages that include this nav should load `nav.css` in their <head> before `style.css`.
// This ensures the header/sidebar rules (solid black nav, layout) have the correct precedence.
// Example: <link rel="stylesheet" href="nav.css">
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Helper: compute initials from username
function initialsFromName($name){
  $name = trim($name);
  if ($name === '') return '';
  $parts = preg_split('/\s+/', $name);
  $first = strtoupper(mb_substr($parts[0],0,1));
  $second = isset($parts[1]) ? strtoupper(mb_substr($parts[1],0,1)) : '';
  return $first . $second;
}

$username = $_SESSION['username'] ?? null;
$loggedIn = !empty($_SESSION['userid']);
// detect current page so we can conditionally hide the account menu on specified pages
$currentPage = basename($_SERVER['PHP_SELF'] ?? '') ;
require_once 'includes/plan_helpers.php';
?>

<nav <?php if ($currentPage === 'index.php') echo 'id="home-nav"'; ?> data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
  <ul class="side-bar">
    <li class="menu-icon">
      <ion-icon onclick="showSidebar()" name="close-outline" id="menuIcon" data-icon="menu-outline"></ion-icon>
    </li>
    <li><a class="<?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a></li>
    <li><a class="<?php echo ($currentPage === 'schedule.php') ? 'active' : ''; ?>" href="schedule.php">Schedule</a></li>
    <li><a class="<?php echo ($currentPage === 'membership.php') ? 'active' : ''; ?>" href="membership.php">Membership</a></li>
    <li><a class="<?php echo ($currentPage === 'team.php') ? 'active' : ''; ?>" href="team.php">The Team</a></li>
    <li><a class="<?php echo ($currentPage === 'ourspace.php') ? 'active' : ''; ?>" href="ourspace.php"> Our Space</a></li>
    <li><a class="<?php echo ($currentPage === 'contacts.php') ? 'active' : ''; ?>" href="contacts.php"> Contact</a></li>
    <?php if ($loggedIn): ?>
    <li><a href="dashboard.php">Profile</a></li>
    <?php if (!empty($_SESSION['plan'])):
      $planClass = strtolower(preg_replace('/[^a-z0-9]+/i','', $_SESSION['plan']));
    ?>
    <li class="plan-badge">
    <a class="plan-badge plan-<?php echo $planClass; ?>" href="membership.php"><?php echo plan_icon_svg($_SESSION['plan']); ?><span class="plan-text">Plan: <?php echo htmlspecialchars($_SESSION['plan']); ?></span></a>
      </li>
    <?php endif; ?>
    <?php else: ?>
      <li><a href="login.php"> Sign-in</a></li>
    <?php endif; ?>
    </ul>
    <ul>
      <li>
        <a class="logo" href="index.php"><img src="assets/assets-junior/logo-transparent-png.png" alt=""></a>
      </li>
      <li class="hideOnMobile"><a class="<?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a></li>
      <li class="hideOnMobile"><a class="<?php echo ($currentPage === 'schedule.php') ? 'active' : ''; ?>" href="schedule.php">Schedule</a></li>
      <li><a class="hideOnMobile <?php echo ($currentPage === 'membership.php') ? 'active' : ''; ?>" href="membership.php">Membership</a></li>
      <li class="hideOnMobile"><a class="<?php echo ($currentPage === 'team.php') ? 'active' : ''; ?>" href="team.php">The Team</a></li>
      <li class="hideOnMobile"><a class="<?php echo ($currentPage === 'ourspace.php') ? 'active' : ''; ?>" href="ourspace.php"> Our Space</a></li>
      <li class="hideOnMobile"><a class="<?php echo ($currentPage === 'contacts.php') ? 'active' : ''; ?>" href="contacts.php"> Contact</a></li>

      <?php if ($loggedIn): ?>
        <li class="hideOnMobile"><a href="dashboard.php">Profile</a></li>
        <?php if (!empty($_SESSION['plan'])): ?>
          <li class="hideOnMobile plan-badge"><a href="dashboard.php">Plan: <?php echo htmlspecialchars($_SESSION['plan']); ?></a></li>
        <?php endif; ?>
        <?php else: ?>
          <li class="hideOnMobile"><a href="login.php"> Sign-in</a></li>
        <?php endif; ?>
        <li class="menu-icon">
          <ion-icon onclick="showSidebar()" name="menu-outline" id="menuIcon" data-icon="menu-outline"></ion-icon>
        </li>
    </ul>
</nav>