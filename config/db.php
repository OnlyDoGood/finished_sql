<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "work_it_out";

$conn = new mysqli($dbhost,$dbuser,$dbpassword,$dbname);

if($conn->connect_error){
  die("Error Connecting to database: ".$conn->connect_error);
} 

?>