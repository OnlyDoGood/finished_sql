<?php
if (session_status() === PHP_SESSION_NONE){
  session_start();
}

function plan_class($plan){
  return strtolower(preg_replace('/[^a-z0-9]+/i','', (string)$plan));
}

function plan_icon_svg($plan){
  $p = plan_class($plan);
  switch($p){
    case 'basic':
      return '<svg class="plan-svg" width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="8" cy="8" r="6" fill="#9ca3af"/></svg>';
    case 'premium':
      return '<svg class="plan-svg" width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 2l2.4 6.9L21 11l-5.1 3.7L17.6 21 12 17.7 6.4 21 7.9 14.7 2.8 11 9.6 8.9 12 2z" fill="#f59e0b"/></svg>';
    default:
      // standard
      return '<svg class="plan-svg" width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="2" y="2" width="12" height="12" rx="2" fill="#06b6d4"/></svg>';
  }
}
