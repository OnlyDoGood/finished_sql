<?php
// Small include to show a persistent profile link for logged-in users
if (session_status() === PHP_SESSION_NONE){
  session_start();
}

if (!empty($_SESSION['userid'])) {
  $name = htmlspecialchars($_SESSION['username'] ?? 'Profile', ENT_QUOTES, 'UTF-8');
   // Prefer including a small stylesheet when available to avoid injecting inline CSS that
   // could conflict with page styles. Fall back to inline styles only if the file is missing.
   $cssPath = 'assets/css/profile.css';
   if (file_exists($cssPath)) {
     echo '<link rel="stylesheet" href="' . str_replace($_SERVER['DOCUMENT_ROOT'], '', $cssPath) . '">';
   } else {
     // fallback inline styles for very old pages
     echo "<style>.profile-link-wrap{position:fixed;top:12px;right:12px;z-index:9999}.profile-link{display:inline-block;background:#06b6d4;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none;font-weight:600;box-shadow:0 6px 18px rgba(2,6,23,0.12)}.profile-link:hover{opacity:0.95}@media (max-width:600px){.profile-link-wrap{top:8px;right:8px}.profile-link{padding:6px 10px;font-size:14px}}</style>";
   }

   // Add accessible id and aria-label
   echo '<div class="profile-link-wrap"><a id="profileLink" aria-label="Open my profile" href="dashboard.php" class="profile-link">' . $name . ' • Profile</a></div>';
} 

?>
