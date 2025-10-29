<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once "config/function.php"; // Include DB connection and validate() function

if(isset($_POST['contactsForm'])) {
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = validate($_POST['username'] ?? '');
    $email = validate($_POST['email'] ?? '');
    $message = validate($_POST['message'] ?? '');

    $errors = [];

    // Server-side validation
    if (empty($username)) $errors[] = "Username is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($message)) $errors[] = "Message cannot be empty.";

    // Verify that the username and email match a logged-in account
    if (isset($_SESSION['userid'])) {
      $userId = (int) $_SESSION['userid'];

      $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND username = ? AND email = ?");
      $stmt->bind_param("iss", $userId, $username, $email);
      $stmt->execute();
      $res = $stmt->get_result();

      if ($res->num_rows !== 1) {
        $errors[] = "Username or email does not match your account.";
      }
      $stmt->close();
    } else {
      $errors[] = "You must be logged in to send a message.";
    }

    if (empty($errors)) {
      $stmt = $conn->prepare("INSERT INTO contact_messages (user_id, username, email, message) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("isss", $_SESSION['userid'], $username, $email, $message);

      if ($stmt->execute()) {
        $_SESSION['success_message'] = "Your message has been sent successfully!";
      } else {
        $_SESSION['error_message'] = "Something went wrong. Please try again later.";
      }
      $stmt->close();

      // Prevent resubmission
      header("Location: contacts.php");
      exit();
    } else {
      $_SESSION['error_message'] = implode("<br>", $errors);
    }
  }
}
?>
