<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once "../config/function.php";

try {
  if (isset($_POST['adminLogin'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $email = validate($_POST["email"]);
      $password = validate($_POST["password"]);

      // Validate fields
      if (empty($email) || empty($password)) {
        throw new Exception("Please enter both email and password.");
      }

      // Prepare admin query
      $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ? AND role = 'admin'");
      if (!$stmt) {
        throw new Exception("An internal error occurred. Please try again later.");
      }

      $stmt->bind_param("s", $email);
      $stmt->execute();
      $result = $stmt->get_result();

      // Check if admin exists
      if ($result->num_rows !== 1) {
        throw new Exception("Invalid admin credentials.");
      }

      $admin = $result->fetch_assoc();

      // Verify password
      if (!password_verify($password, $admin["password"])) {
        throw new Exception("Incorrect email or password.");
      }

      // Set admin session
      $_SESSION["admin_id"] = $admin["id"];
      $_SESSION["admin_username"] = $admin["username"];
      $_SESSION["role"] = $admin["role"];

      // Redirect to admin dashboard
      header("Location: admin-dashboard.php");
      exit();
    }
  }
} catch (Exception $e) {
  $_SESSION['error_message'] = $e->getMessage();
  header("Location: index.php");
  exit();
} finally {
  if (isset($stmt)) $stmt->close();
}
?>
