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

  // Detect AJAX requests
  $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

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
      // keep the user on the profile page so they can correct the input
      $msg = "All fields required";
      if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $msg]);
        exit();
      }
      $_SESSION['profile_error'] = $msg;
      header("Location: profile-edit.php");
      exit();
    }

    //insert into user_profile table
    $stmt = $conn->prepare("INSERT INTO user_profile(user_id, goal, gender, age, weight, height, activity_level)
                                  VALUES(?, ?, ?, ?, ?, ?, ?)");

    if(!$stmt){
      error_log("Prepare failed: " . $conn->error);
      $msg = "Something went wrong. Refresh the page or try again later";
      if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $msg]);
        exit();
      }
      // send user back to the profile page with an error message instead of kicking them to login
      $_SESSION['profile_error'] = $msg;
      header("Location: profile-edit.php");
      exit();
    }

    $stmt->bind_param("issidds", $user_id, $goal, $gender, $age, $weight, $height, $activity_level);

    if($stmt->execute()){
      // success
      unset($_SESSION['new_user']); // important line because it prevents endless loop of profile page
      $successMsg = "Profile setup complete!";
      // Build profile array to return to AJAX callers
      $profileOut = [
        'age' => $age,
        'weight' => $weight,
        'height' => $height,
        'gender' => $gender,
        'activity_level' => $activity_level,
        'goal' => $goal
      ];
      if ($isAjax) {
        header('Content-Type: application/json');
        // AJAX callers should go to the dashboard after completing profile
        echo json_encode(['success' => true, 'message' => $successMsg, 'profile' => $profileOut, 'redirect' => 'dashboard.php']);
        exit();
      }
      // Non-AJAX: redirect the user to the dashboard so they see their updated profile
      $_SESSION['profile_success'] = "$successMsg Welcome aboard.";
      header("Location: dashboard.php");
      exit();
    }else{
      error_log("Insert failed: " . $stmt->error);
      $msg = "Something went wrong while saving your profile. Refresh page or try again later.";
      if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $msg]);
        exit();
      }
      $_SESSION['profile_error'] = $msg;
      header("Location: profile-edit.php");
      exit();
    }
  }
?>



