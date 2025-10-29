<?php
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }
  require_once "config/db.php";

  //only allow access if user came from registration page or if logged in
  if (!isset($_SESSION['userid']) && !isset($_SESSION['new_user'])) {
    header("Location: login.php");
    exit();
  }

  
  //sanitize user input
  function userProfile_input($data){
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
  }

  //Handle form submission
  if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['profile'])){
    $user_id = $_SESSION['userid'];
    $goal = userProfile_input($_POST['goal'] ?? '');
    $gender = userProfile_input($_POST['gender'] ?? '');
    $age = userProfile_input($_POST['age'] ?? '');
    $weight = userProfile_input($_POST['weight'] ?? '');
    $height = userProfile_input($_POST['height'] ?? '');
    $activity_level = userProfile_input($_POST['activity_level'] ?? '');
  

    //empty field validation
    if(empty($goal) || empty($gender) || empty($age) || empty($weight) || empty($height) || empty($activity_level)){
      $_SESSION['profile_error'] = "All fields required";
      header("Location: login.php");
      exit();
    }

    //insert into user_profile table
    $stmt = $conn->prepare("INSERT INTO user_profile(user_id, goal, gender, age, weight, height, activity_level)
                                  VALUES(?, ?, ?, ?, ?, ?, ?)");

    if(!$stmt){
      error_log("Prepare failed: " . $conn->error);
      $_SESSION['profile_error'] = "Something went wrong. Refresh the page or try again later";
      header("Location: login.php");
      exit();
    }

    $stmt->bind_param("issidds", $user_id, $goal, $gender, $age, $weight, $height, $activity_level);

    if($stmt->execute()){
      $_SESSION['profile_success'] = "Profile setup complete! Welcome aboard.";
      unset($_SESSION['new_user']); // important line becaause it prevents endless loop of profile page
      header("Location: membershipForm.php");
      exit();
    }else{
      error_log("Insert failed: " . $stmt->error);
      $_SESSION['profile_error'] = "Something went wrong while saving your profile. Refresh page or try again later.";
      header("Location: login.php") ;
      exit();
    }
  }
?>



