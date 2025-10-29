<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "includes/header-2.php";
?>

  <div class="hero-passes"  data-aos="fade-down" data-aos-duration="1000" data-aos-delay="200">
        <h2 class="classes">membership plans </h2>
        <p>Save time and register for your membership ahead of time! We also offer personal training. Please stop in or call to learn more and schedule your training sessions: (585) 697-4871.</p> 
    </div>
        <main class="site-content">
        <div class="container">
          
            <hr class="divider">

            <!-- Membership Sign-up Plans Section -->
            <section class="memberships-section">
                <h2>Membership Plans</h2>
                <div class="plans-container">
                    
                    <!-- Plan 1: Basic -->
                    <div class="plan-card">
                        <h3>Basic</h3>
                        <p class="plan-price">$49<span>/month</span></p>
                        <ul class="plan-features">
                            <li>Access to all group classes</li>
                            <li>Use of gym facilities</li>
                            <li class="unavailable">Personal trainer sessions</li>
                            <li class="unavailable">Nutritional plan</li>
                        </ul>
                        <a href="membershipForm.php" class="signup-btn">Sign Up</a>
                    </div>

                    <!-- Plan 2: Premium -->
                    <div class="plan-card featured">
                        <h3>Premium</h3>
                        <p class="plan-price">$79<span>/month</span></p>
                        <ul class="plan-features">
                            <li>Everything in Basic</li>
                            <li>2 personal trainer sessions/month</li>
                            <li>Personalized nutritional plan</li>
                            <li>Access to exclusive workshops</li>
                        </ul>
                        <a href="membershipForm.php" class="signup-btn">Sign Up</a>
                    </div>

                    <!-- Plan 3: Ultimate -->
                    <div class="plan-card">
                        <h3>Ultimate</h3>
                        <p class="plan-price">$129<span>/month</span></p>
                        <ul class="plan-features">
                            <li>Everything in Premium</li>
                            <li>Unlimited personal training</li>
                            <li>Daily smoothie at the juice bar</li>
                            <li>Guest passes</li>
                        </ul>
                        <a href="membershipForm.php" class="signup-btn">Sign Up</a>
                    </div>

                </div>
            </section>
        </div>
    </main>
<?php include "includes/footer-2.php";?>