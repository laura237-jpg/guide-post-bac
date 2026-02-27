<!DOCTYPE html>
<html>
<head>
	<title> contact page </title>
	<link rel="stylesheet" type="text/css" href="contact.css">
</head>
<body>
	<div class="logo">
      <img src="LOGO.png">
   <h1>INSTITUT UNIVERSITAIRE ET STRATEGIQUE DE L'ESTUAIRE (IUEs/Insam)</h1>
       <h2> ESTUARY ACADEMIC AND STRATEGIC INSTITUTE</h2><br>
<form class="lion" action="#" method="POST">
	<div>
	<label>Student :</label>
	<input type="text" name="pen" placeholder="enter the student's name"><br>
	<label>Speciality :</label>
	<input type="text" name="pen1" placeholder="enter the student's Speciality"><br>
	<label>Message :</label>
	<textarea type="text" name="pen2" placeholder="Leave a message"></textarea><br>
	<input type="submit" name="send" value="send"><br><br><br><br><br><br><br>
 <a href="project1.html" class="back"> Go back to previous page </a>
	</div>
</form>	
</body>
</html>

<?php

$sou= mysqli_connect("127.0.0.1","STELLA","stella","studentcontact");

if (isset($_POST['send'])) {
	$a = $_POST['pen'];
	$b = $_POST['pen1'];
	$c = $_POST['pen2'];
	
	$insert = "INSERT INTO contact (Student,Speciality,Message) values ('$a','$b','$c')";
	$query = mysqli_query($sou,$insert);
	$db=mysli_select_db("studentcontact");
	if ($db==true) {
		echo "connection succeeeded";
	}
	else{
		echo "connetion failed";
	}

};
?>