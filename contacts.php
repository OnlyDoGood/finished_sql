<?php
  if (isset($_POST['contactsForm'])) {
    include "contact-handler.php";
  }

?>

<?php include "includes/header-2.php";?>

  </nav> 
    <div class="hero-contact">
      <h2 class="classes"> Contact Us </h2>
      <p>We’re proud to be a part of the Canandaigua community, and hope you’ll join us on your health and wellness journey! <br>
      You can find us on South Main Street – Look for Building 523!</p>
      <div class="contact-info">
        <div class="contact-item">
            <ion-icon name="location"></ion-icon>
            <h3>Address</h3>
            <p>No 19 Fagba crescent Agidingbi Ikeja Lagos</p>
        </div>
      <div class="contact-item">
          <ion-icon name="call"></ion-icon>
          <h3>Phone</h3>
          <p>(+234)8124289212</p>
      </div>
      <div class="contact-item">
          <ion-icon name="mail-outline"></ion-icon>
          <h3>Email</h3>
          <p>
            <a href="mailto:">Desmondodogwu306@gmail.com</a>
          </p>
      </div>
    </div>
    </div>
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION['success_message'])) {
        echo '<div class="message success">'.htmlspecialchars($_SESSION['success_message']).'</div>';
        unset($_SESSION['success_message']);
    }

    if (isset($_SESSION['error_message'])) {
        echo '<div class="message error">'.htmlspecialchars($_SESSION['error_message']).'</div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <style>
      .message {
        padding: 12px 20px;
        margin-bottom: 15px;
        border-radius: 5px;
      }
      .success { background-color: #d4edda; color: #155724; }
      .error { background-color: #f8d7da; color: #721c24; }
    </style>

    <div class="contact-form" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
      <img src="assets/assets-junior/man-9163758_1280.jpg" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600" alt="">
      <form action="" method="post">
        <h2>Send us a message</h2>
        <div class="form-group">
          <label for="name">Username</label>
          <input type="text" id="name" name="username" placeholder="Username" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" placeholder="Type message" required></textarea>
        </div>
        <button type="submit" name="contactsForm">Submit</button>
      </form>
    </div>


<?php include "includes/footer-2.php";?>