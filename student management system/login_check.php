<?php
include "login.php";

$host = "localhost";
$user = "root";
$password = "";
$db = "schooldatabase";

$con = mysqli_connect($host, $user, $password, $db);

if($con===false){
    die ("connection error");
}

if (isset($_POST['submit'])) {
	$a = $_POST['username'];
	$b = $_POST['password'];
	

	

	$insert = "INSERT INTO user(username,password) values ('$a','$b')";

	$run = mysqli_query($con,$insert);
}
?>



