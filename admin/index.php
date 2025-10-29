<?php 
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }

  if (isset($_POST['adminLogin'])) {
    include "admin-login-code.php";
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login Form</title>
  <link rel="stylesheet" href="assets/css/admin-login.css">
</head>
<body>
  <div class="container">
    <div class="form-box">
      <form action="" method="post">
        <h2>Admin Login</h2>
        <!-- Show login error message here -->
        <?php if (isset($_SESSION['error_message'])): ?>
          <div class="message error"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <input type="email" name="email" placeholder="Email" >
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="adminLogin">Login</button>
      </form>
    </div>
  </div>
 
</body>
</html>