<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once "../config/function.php";

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit();
}

if(isset($_POST["saveUser"])){
  if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = validate($_POST["name"]);
    $username = validate($_POST["username"]);
    $email = validate($_POST["email"]);
    $password = validate($_POST["password"]);
    $role= validate($_POST["role"]);
    $is_ban = validate($_POST["is_ban"]) ? 1 : 0;
    $hashed_password = password_hash($password,PASSWORD_DEFAULT);

    if(empty($name) || empty($username) || empty($email) || empty($password)){
      redirect("users-create.php","Please fill all the input fields");
    }

    $stmt = $conn->prepare("INSERT INTO users (name,username,email,password,role,is_ban) 
                                   VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssi", $name, $username, $email, $hashed_password,$role, $is_ban);

    if($stmt->execute()){
      redirect("users.php", "User/Admin added successfully");
    }else{
      redirect("users-create.php", "Something went wrong");
    }
  }
}

if(isset($_POST['updateUser'])){
  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = validate($_POST["name"]);
    $username = validate($_POST["username"]);
    $email = validate($_POST["email"]);
    $password = validate($_POST["password"]);
    // New admin-editable goal fields
    $fitness_goals = $_POST['fitness_goals'] ?? '';
    $weight_goal_raw = $_POST['weight_goal'] ?? '';
    $target_date_raw = $_POST['target_date'] ?? '';
    $role= validate($_POST["role"]);
    $is_ban = validate($_POST["is_ban"]) ? 1 : 0;
    $hashed_password = password_hash($password,PASSWORD_DEFAULT);

    if(empty($name) || empty($username) || empty($email) || empty($password)){
      redirect("users-create.php","Please fill all the input fields");
    }

    $userId = validate($_POST['userId']);

    $user = getById('users', $userId);
    if($user['status'] != 200){
      redirect('users-edit.php?id='.$userId,'No such Id found');
    }


    // For simplicity and to correctly set NULLs when fields are empty, build a safe escaped update query.
    $nameEsc = $conn->real_escape_string($name);
    $usernameEsc = $conn->real_escape_string($username);
    $emailEsc = $conn->real_escape_string($email);
    $passwordEsc = $conn->real_escape_string($hashed_password);
    $roleEsc = $conn->real_escape_string($role);
    $fitnessEsc = $conn->real_escape_string($fitness_goals);
    $weight_goal = ($weight_goal_raw !== '' && $weight_goal_raw !== null) ? (float)$weight_goal_raw : 'NULL';
    $target_date = (!empty($target_date_raw)) ? "'" . $conn->real_escape_string($target_date_raw) . "'" : 'NULL';

    $sql = "UPDATE users SET name = '$nameEsc', username = '$usernameEsc', email = '$emailEsc', password = '$passwordEsc', role = '$roleEsc', is_ban = $is_ban, ";
    $sql .= "fitness_goals = '" . $fitnessEsc . "', weight_goal = $weight_goal, target_date = $target_date " ;
    $sql .= "WHERE id = " . (int)$userId;

    if ($conn->query($sql)) {
      redirect('users-edit.php?id='.$userId, 'User/Admin Updated successfully');
    } else {
      redirect("users-edit.php?id=".$userId, "Something went wrong: " . $conn->error);
    }
  }
}
?>