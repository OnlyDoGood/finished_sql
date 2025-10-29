<?php
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }

  require_once "config/db.php";

  function text_input($data){
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data; 
  }
  try{
    if(isset($_POST['login'])){
      if($_SERVER["REQUEST_METHOD"]=="POST"){
        $email = text_input($_POST["email"]);
        $password = text_input($_POST["password"]); 

        //validate required fields
        if(empty($email) || empty($password)){
          throw new Exception("Please enter both email and password.");
        }

        //Prepare statement safely to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, username, password, is_ban FROM users WHERE email = ? AND role = 'user'");

        if(!$stmt){
          throw new Exception("An internal error occurred. Please try again later.");
        }

        $stmt->bind_param("s", $email);
        if(!$stmt->execute()){
          throw new Exception("An internal error occurred while processing your request. Please try again later.");
        }

        $result = $stmt->get_result();
        if(!$result){
          throw new Exception("Failed to fetch login data. Please try again later.");
        }

        //Authentication logic
        if($result->num_rows !== 1){
          throw new Exception("Invalid email or password.");
        }
        
        $user = $result->fetch_assoc();

        //Check if the user is banned
        if ($user["is_ban"] === 1) {
          throw new Exception("Your account has been banned. Please contact support.");
        }

        //verify password
        if(!password_verify($password, $user["password"])){
          throw new Exception("Incorrect email or password.");
        }
        //Successful login
        $_SESSION['authenticated'] = true;
        $_SESSION["userid"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        // ✅ Fetch user's active or last plan from database
        $planQuery = $conn->prepare("
          SELECT plan 
          FROM memberships 
          WHERE email = ? 
          ORDER BY created_at DESC 
          LIMIT 1
        ");
        $planQuery->bind_param("s", $email);
        $planQuery->execute();
        $planResult = $planQuery->get_result();
        if ($planResult && $planResult->num_rows === 1) {
          $planData = $planResult->fetch_assoc();
          $_SESSION['plan'] = $planData['plan']; // so dashboard & plan_guard recognize it
        }
        $planQuery->close();
        
        //Redirect to dashboard
        header("Location: dashboard.php"); 
      } 
    }
  } catch (Exception $e) {
    //Handle errors gracefully
      $_SESSION['error_message'] = $e->getMessage();
      header("Location: login.php");
      exit();

    } finally {
      //clean up resources if error occurs  
      if(isset($stmt)) $stmt->close();
      if(isset($check)) $check->close();
    }

?>