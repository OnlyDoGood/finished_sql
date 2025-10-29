<?php 
  session_start();

  if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
  }

  include "includes/header-2.php"; 

  if (isset($_POST['checkout'])) {
    include "createCheckout.php";
  }
?>


  <div class="container membership-form" data-aos="fade-up" data-aos-duration="800">
    <h2>Membership Registration</h2>
    <p>Please complete the form below to sign up for your membership plan.</p>

    <form action="" method="POST" class="membership-signup-form">
      <h3>Personal Information</h3>
      <div class="form-group">
        <label for="full_name">Full Name:</label>
        <input type="text" name="full_name" id="full_name" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address:</label>
        <input type="email" name="email" id="email" required>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="tel" name="phone" id="phone" required>
      </div>

      <h3>Membership Plan</h3>
      <?php $selected_plan = $_GET['plan'] ?? ''; ?>
      <div class="form-group">
        <label for="plan">Select Membership Plan:</label>
        <select name="plan" id="plan" required>
          <option value="">-- Choose a Plan --</option>
          <option value="Basic" <?= $selected_plan === 'Basic' ? 'selected' : '' ?>>Basic - $49/month</option>
          <option value="Premium" <?= $selected_plan === 'Premium' ? 'selected' : '' ?>>Premium - $79/month</option>
          <option value="Ultimate" <?= $selected_plan === 'Ultimate' ? 'selected' : '' ?>>Ultimate - $129/month</option>
        </select>
      </div>

      <div class="form-group">
        <label for="duration">Duration:</label>
        <select name="duration" id="duration" required>
          <option value="">-- Select Duration --</option>
          <option value="1 month">1 Month</option>
          <option value="3 months">3 Months</option>
          <option value="6 months">6 Months</option>
          <option value="12 months">12 Months</option>
        </select>
      </div>

      <div class="form-group checkbox">
        <input type="checkbox" name="agree_terms" id="agree_terms" required>
        <label for="agree_terms">I agree to the <a href="#">terms and conditions</a>.</label>
      </div>

      <div class="form-group">
        <button type="submit" name="checkout" class="btn-submit">Proceed to Payment</button>
      </div>
    </form>
  </div>

  <?php include "includes/footer-2.php"; ?>
