<?php include "includes/header-2.php";?>

  <?php
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }

  if (isset($_POST['login'])) {
    include "login-code.php";
  }

  if (isset($_POST['register'])) {
    include "register-code.php";
  }

  if (isset($_POST['profile'])) {
    include "userProfile-code.php";
  }


  //set active default
  $activeForm = "login";

  //if register had an error...
  if(isset($_SESSION['register_error'])){
    $activeForm = "register";
  }

  //if registration was successful show profile form
  if(isset($_SESSION['new_user']) && $_SESSION['new_user'] === true){
    $activeForm = "profile";
  }

  //if login failed show login fails(still show default login page)
  if(isset($_SESSION['error_message'])){
    $activeForm = "login";
  }
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login & Register Form</title>
  <link rel="stylesheet" href="assets/css/login-style.css">
</head>
<body>
  <!-- Login form -->
  <div class="auth-page">
    <div class="container">
      <div class="form-box <?php echo $activeForm === 'login' ? 'active' : ''; ?>" id="login-form">
        <form action="" method="post">
          <h2>Login</h2>

          <!-- Show register success message here -->
          <?php if (isset($_SESSION['register_success'])): ?>
            <div class="message success"><?php echo $_SESSION['register_success']; unset($_SESSION['register_success']); ?></div>
          <?php endif; ?>
          <!-- Show login error message here -->
          <?php if (isset($_SESSION['error_message'])): ?>
            <div class="message error"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
          <?php endif; ?>

          <input type="email" name="email" placeholder="Email" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit" name="login">Login</button>
          <p>Don't have an account? <a href="#">Register</a></p>
        </form>
      </div>

      <!-- Register form -->
      <div class="form-box <?php echo $activeForm === 'register' ? 'active' : ''; ?>" id="register-form">
        <form action="" method="post">
          <h2>Register</h2>

          <?php if (isset($_SESSION['register_success'])): ?>
            <div class="message success"><?php echo $_SESSION['register_success']; unset($_SESSION['register_success']); ?></div>
          <?php endif; ?>

          <?php if (isset($_SESSION['register_error'])): ?>
            <div class="message error"><?php echo $_SESSION['register_error']; unset($_SESSION['register_error']); ?></div>
          <?php endif; ?>

          <input type="text" name="firstname" placeholder="Enter Your Firstname" required>
          <input type="text" name="lastname" placeholder="Enter Your Lastname" required>
          <input type="text" name="username" placeholder="Enter Your Username" required>
          <input type="email" name="email" placeholder="Enter Your Email" required>
          <input type="password" name="password" placeholder="Input Password" required>
          <button type="submit" name="register">Register</button>
          <p>Already have an account? <a href="#">Login</a></p>
        </form>
      </div>

      <!-- Profile Setup form -->
      <div class="form-box <?php echo $activeForm === 'profile' ? 'active' : ''; ?>" id="profile-form">
        <form action="" method="post">
          <h2>Set Up Your Profile</h2>

          <?php if (isset($_SESSION['profile_error'])): ?>
            <div class="message error"><?= $_SESSION['profile_error']; unset($_SESSION['profile_error']); ?></div>
          <?php endif; ?>

          <input type="number" name="age" placeholder="Enter your Age" min="10" max="100" required>
          <input type="number" name="weight" step="0.1" placeholder="Weight (kg)" required>
          <input type="number" name="height" step="0.1" placeholder="Height (cm)" required>

          <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>

          <select name="activity_level" required>
            <option value="">Select Activity Level</option>
            <option value="Sedentary">Sedentary (little or no exercise)</option>
            <option value="Lightly active">Lightly active (light exercise/sports 1–3 days/week)</option>
            <option value="Moderately active">Moderately active (3–5 days/week)</option>
            <option value="Very active">Very active (6–7 days/week)</option>
            <option value="Extra active">Extra active (very intense exercise or physical job)</option>
          </select>

          <select name="goal" required>
            <option value="">Select Goal</option>
            <option value="Lose Weight">Lose Weight</option>
            <option value="Maintain Weight">Maintain Weight</option>
            <option value="Gain Weight">Gain Weight</option>
          </select>

          <button type="submit" name="profile">Save Profile</button>
        </form>
      </div>
    </div>
  </div>
  
  <script src="assets/js/login-script.js"></script>
</body>
</html>

<?php include "includes/footer.php";?>