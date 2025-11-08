<?php
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }

  require_once "config/db.php";
  require_once "includes/stripeConfig.php";

  function checkout_input($data){
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data; 
  }

  if(isset($_POST['checkout'])){
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = checkout_input($_POST["full_name"]);
    $email = checkout_input($_POST["email"]);
    $phone = checkout_input($_POST["phone"]);
    $plan = checkout_input($_POST["plan"]);
    $duration = checkout_input($_POST["duration"]);

    if (empty($full_name) || empty($email) || empty($plan) || empty($duration)) {
      die("Please fill all required fields.");
    }

    $prices = [
        "Basic" => 49,
        "Premium" => 79,
        "Ultimate" => 129
    ];

    $months = intval(preg_replace('/[^0-9]/', '', $duration));
    $amount = $prices[$plan] * $months; // total

    // Store preliminary info (optional, before payment confirmation)
    $stmt = $conn->prepare("INSERT INTO memberships_temp (full_name, email, phone, plan, duration, amount, created_at)
                            VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssd", $full_name, $email, $phone, $plan, $duration, $amount);
    $stmt->execute();
    $temp_id = $stmt->insert_id;
    $stmt->close();

  // Create Stripe Checkout Session
  // Build absolute URLs dynamically so redirects work regardless of local folder name
  $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'];
  // dirname of the current script (e.g. /fitness)
  $basePath = rtrim(dirname($_SERVER['PHP_SELF']), '\/');
  $successUrl = $protocol . '://' . $host . $basePath . '/success.php?session_id={CHECKOUT_SESSION_ID}&temp_id=' . $temp_id;
  $cancelUrl = $protocol . '://' . $host . $basePath . '/cancel-payment.php';

  $session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
      'price_data' => [
        'currency' => 'usd',
        'product_data' => [
          'name' => "$plan Membership ($duration)",
        ],
        'unit_amount' => $amount * 100, // amount in cents
      ],
      'quantity' => 1,
    ]],
    'mode' => 'payment',
    'customer_email' => $email,
    'success_url' => $successUrl,
    'cancel_url' => $cancelUrl,
  ]);

    header("Location: " . $session->url);
    exit;
  }

}

?>