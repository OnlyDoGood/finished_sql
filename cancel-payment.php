<?php include "includes/header-2.php"; ?>

<style>
  .cancel-page {
    text-align: center;
    padding: 80px 20px;
    max-width: 600px;
    margin: 0 auto;
    font-family: "Varta", sans-serif;
  }

  .cancel-page h2 {
    font-size: 36px;
    font-weight: 700;
    color: #d9534f; /* red tone for cancellation */
    margin-bottom: 20px;
  }

  .cancel-page p {
    font-size: 18px;
    color: #555;
    margin-bottom: 40px;
    line-height: 1.6;
  }

  .cancel-page .btn {
    display: inline-block;
    background-color: #ffc633;
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    padding: 12px 30px;
    border-radius: 6px;
    transition: 0.3s ease;
  }

  .cancel-page .btn:hover {
    background-color: #f7bf30;
    transform: scale(1.05);
  }
</style>

<div class="cancel-page" data-aos="fade-up" data-aos-duration="800">
  <h2>Payment Cancelled</h2>
  <p>Your payment was cancelled.<br>You can return to the membership page to try again.</p>
  <a href="membershipForm.php" class="btn">Go Back</a>
</div>

<?php include "includes/footer-2.php"; ?>
