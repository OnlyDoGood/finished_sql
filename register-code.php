<?php
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }
  require_once "config/db.php";

  //sanitize user input
  function user_input($data){
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
  }

  try{
    if(isset($_POST['register'])){
      if($_SERVER["REQUEST_METHOD"]== "POST"){
        $firstname = user_input($_POST["firstname"]);
        $lastname = user_input($_POST["lastname"]);
        $username = user_input($_POST["username"]);
        $email = user_input($_POST["email"]);
        $password = user_input($_POST["password"]);

        if(empty($firstname) || empty($lastname) || empty($username) || empty($email) || empty($password)){
          $_SESSION['register_error'] = "All fields are required!";
          header("Location: login.php");
          exit();
        }

        //Validate email format
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
          $_SESSION['register_error'] = "Invalid email format!";
          header("Location: login.php");
          exit();
        }

        //Validate username (letters, numbers, underscore only)
        if(!preg_match('/^[A-Za-z0-9_]+$/', $username)){
          $_SESSION['register_error'] = "Username can only contain letters, numbers, and underscores!";
          header("Location: login.php");
          exit();
        }

        //Validate password strength
        // if(strlen($password) < 8){
        //   $_SESSION['register_error'] = "Password must be at least 8 characters long!";
        //   header("Location: login.php");
        //   exit();
        // }
        // if(!preg_match('/[A-Z]/', $password)){
        //   $_SESSION['register_error'] = "Password must contain at least one uppercase letter!";
        //   header("Location: login.php");
        //   exit();
        // }
        // if(!preg_match('/[0-9]/', $password)){
        //   $_SESSION['register_error'] = "Password must contain at least one number!";
        //   header("Location: login.php");
        //   exit();
        // }
        // if(!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)){
        //   $_SESSION['register_error'] = "Password must contain at least one special character!";
        //   header("Location: login.php");
        //   exit();
        // }

        //hashed password
        $hashed_password = password_hash($password,PASSWORD_DEFAULT);

        //check if email or username already exists in database
        $check = $conn->prepare("SELECT * FROM users WHERE email = ? OR username = ? ");
        if(!$check){
          throw new Exception("Prepare statement failed: " . $conn->error);
        }

        $check->bind_param("ss", $email, $username);
        $check->execute();
        $result = $check->get_result();
      }

      if($result && $result->num_rows == 1){
        $_SESSION['register_error'] = "Email or username already exists!";
        header("Location: login.php");
        exit();
      }

      //Automatically assign role and ban status
      $role = 'user';   // all users from this form are standard users
      $is_ban = 0;      // default: not banned

      //insert new user into database
      $stmt = $conn->prepare("INSERT INTO users (firstname,lastname,username,email,password,role,is_ban) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?)");

      if(!$stmt){
        throw new Exception("Prepare statement failed: " . $conn->error);
      }

      $stmt->bind_param("ssssssi", $firstname, $lastname, $username, $email, $hashed_password, $role, $is_ban);
      
      if($stmt->execute()){
        $_SESSION['register_success'] = "Registration successful, Let's personalize your experience!";
         // Save user info in session for profile setup
        $_SESSION['userid'] = $stmt->insert_id;
        $_SESSION['username'] = $username;
        // Redirect to the userprofile page
        $_SESSION['new_user'] = true; // mark that this is a new user registration (a flag sort of).
        header("Location: login.php");
        exit();
      }else{
        error_log("Database error: " . $stmt->error);
        $_SESSION['register_error'] = "Something went wrong. Please try again later.";
        header("Location: login.php");
        exit();
      }
    }
  }catch(Exception $e){
    //Log detailed error but show a generic message to the user
    error_log("Registration error: " . $e->getMessage());
    $_SESSION['register_error'] = "Unexpected error occurred. Please try again later.";
    header("Location: login.php");
    exit();
  }finally{
    //clean up resources safely
    if(isset($stmt)) $stmt->close();
    if(isset($check)) $check->close();
  }
?>