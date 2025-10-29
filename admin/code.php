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


    $stmt = $conn->prepare("UPDATE users SET name = ?,username = ?,email = ?,password = ?,role = ?, is_ban = ? WHERE id= ? ");

    $stmt->bind_param("sssssii", $name, $username, $email, $hashed_password,$role, $is_ban, $userId);

    if($stmt->execute()){
      redirect('users-edit.php?id='.$userId, 'User/Admin Updated successfully');
    }else{
      redirect("users-create.php", "Something went wrong");
    }
  }
}
?>