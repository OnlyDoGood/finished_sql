<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once "db.php";

if (!function_exists('validate')) {
  function validate($inputData) {
    global $conn;
    $validatedData = mysqli_real_escape_string($conn, $inputData);
    return trim($validatedData);
  }
}

if (!function_exists('redirect')) {
  function redirect($url, $status) {
    $_SESSION['status'] = $status;
    header("Location: " . $url);
    exit(0);
  }
}

if (!function_exists('alertMessage')) {
  function alertMessage() {
    if (isset($_SESSION["status"])) {
      echo '<div class="alert alert-success">
              <h6>' . $_SESSION['status'] . '</h6>
            </div>';
      unset($_SESSION['status']);
    }
  }
}

if (!function_exists('getAll')) {
  function getAll($tablename) {
    global $conn;
    $table = validate($tablename);
    $query = "SELECT * FROM $table";
    $result = mysqli_query($conn, $query);
    return $result;
  }
}

if (!function_exists('checkParamId')) {
  function checkParamId($paramType) {
    if (isset($_GET[$paramType])) {
      return $_GET[$paramType] != null ? $_GET[$paramType] : "No id found";
    } else {
      return "No id given";
    }
  }
}

if (!function_exists('getById')) {
  function getById($tablename, $id) {
    global $conn;
    $table = validate($tablename);
    $id = validate($id);

    $query = "SELECT * FROM $table WHERE id='$id' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result) {
      if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        return [
          'status' => 200,
          'message' => 'Fetched data',
          'data' => $row
        ];
      } else {
        return [
          'status' => 404,
          'message' => 'No Data Record'
        ];
      }
    } else {
      return [
        'status' => 500,
        'message' => 'Something went wrong'
      ];
    }
  }
}

if (!function_exists('deleteQuery')) {
  function deleteQuery($tablename, $id) {
    global $conn;
    $table = validate($tablename);
    $id = validate($id);
    $query = "DELETE FROM $table WHERE id='$id' LIMIT 1";
    return mysqli_query($conn, $query);
  }
}
?>
