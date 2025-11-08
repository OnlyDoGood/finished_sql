<?php
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }

  require_once "config/db.php";
  require_once "includes/stripeConfig.php";

  // ✅ Ensure user is logged in
  if (empty($_SESSION['userid'])) {
    header('Location: login.php');
    exit();
  }

  if (isset($_GET['session_id'])) {
    $session_id = $_GET['session_id'];
    $temp_id = $_GET['temp_id'] ?? null;

    // Retrieve the Checkout Session and PaymentIntent from Stripe with error handling
    $errorMessage = null;
    try {
      $session = \Stripe\Checkout\Session::retrieve($session_id);
      $payment_intent = null;
      if (!empty($session->payment_intent)) {
        $payment_intent = \Stripe\PaymentIntent::retrieve($session->payment_intent);
      }
    } catch (\Exception $e) {
      // Log error to server error log and show a friendly message
      error_log('Stripe API error on success.php: ' . $e->getMessage());
      $errorMessage = 'There was a problem verifying your payment with the payment provider. Please contact support or try again.';
      $session = null;
      $payment_intent = null;
    }

    if ($payment_intent->status === 'succeeded' && $temp_id) {
      // Fetch user record from DB
      $query = $conn->prepare("SELECT email, plan FROM memberships_temp WHERE id = ?");
      $query->bind_param("i", $temp_id);
      $query->execute();
      $result = $query->get_result();
      $tempData = $result->fetch_assoc();
      $query->close();

      // Move record from temp to main membership table
      $stmt = $conn->prepare("INSERT INTO memberships (full_name, email, phone, plan, duration, amount, stripe_payment_id, payment_status, created_at) SELECT full_name, email, phone, plan, duration, amount, ?, ?, NOW() FROM memberships_temp WHERE id = ?");
      $paymentStatus = $payment_intent->status; // e.g., "succeeded"
      $stmt->bind_param("ssi", $payment_intent->id, $paymentStatus, $temp_id);
      $stmt->execute();
      $stmt->close();

      // Automatically log user in using session
      //$_SESSION['email'] = $tempData['email'];  
      $_SESSION['plan'] = $tempData['plan']; //dashboard will recognize plan
      //$_SESSION['is_logged_in'] = true;

      // Optionally delete temp record
      $conn->query("DELETE FROM memberships_temp WHERE id = " . intval($temp_id));
    }

?>
    
   <?php include "includes/header-2.php"; ?> 
    <style>
      .success-container {
        max-width: 600px;
        margin: 100px auto;
        text-align: center;
        background: #ffffff;
        padding: 50px 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        animation: fadeIn 0.6s ease-in-out;
      }

      .success-container h2 {
        font-size: 2.2rem;
        font-weight: 800;
        color: #2ecc71; /* green success color */
        margin-bottom: 20px;
      }

      .success-container p {
        font-size: 1.1rem;
        color: #333;
        margin-bottom: 15px;
        line-height: 1.6;
      }

      .success-container strong {
        color: #000;
        font-weight: 700;
      }

      .success-container .btn {
        display: inline-block;
        padding: 12px 25px;
        background: #2ecc71;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        transition: 0.3s ease;
      }

      .success-container .btn:hover {
        background: #27ae60;
        transform: scale(1.05);
      }

      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
      }
  </style>

    <div class="success-container">
    <?php if ($errorMessage): ?>
      <h2>Payment verification failed</h2>
      <p><?= htmlspecialchars($errorMessage) ?></p>
      <p>If your card was charged, please contact support with your transaction details.</p>
      <a href="index.php" class="btn">Return home</a>
    <?php else: ?>
      <h2>🎉 Payment Successful!</h2>
      <p>Thank you for signing up for the 
        <strong><?= htmlspecialchars($session->metadata->plan ?? 'Membership') ?></strong>.</p>
      <p>A confirmation has been sent to 
        <strong><?= htmlspecialchars($session->customer_email) ?></strong>.</p>
      <a href="dashboard.php" class="btn">Proceed to Dashboard</a>
    <?php endif; ?>
  </div>

  <?php include "includes/footer-2.php"; ?>
  <?php
  } 
?>
