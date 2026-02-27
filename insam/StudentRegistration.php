<!DOCTYPE html>
<html>
<head>
	<title>Student Registration</title>
	<link rel="stylesheet" type="text/css" href="registration.css">
</head>
<body>

<form name="registration" method="POST">
	<div>
<label>Name</label>
<input type="text" name="pen" placeholder="enter the student's name"> <br><br>
<label>Speciality</label>
<input type="text" name="pen1" placeholder="enter the student's speciality"> <br><br>
<label>Sex</label>
<input type="radio" name="pen2" value="Male"> Male
<input type="radio" name="pen2" value="Female"> Female <br><br>
<label>Contact</label>
<input type="integer" name="pen3" placeholder="enter the student's contact"> <br><br>
<label>Country</label>
<input type="text" name="pen4" placeholder="enter the student's country"> <br><br>
<label>Matricule</label>
<input type="text" name="pen5" placeholder="enter the student's matricule"> <br><br>
<label>Year:</label>
<select name="pen6">
<option>2000</option>
<option>2001</option>
<option>2002</option>
<option>2003</option>
<option>2004</option>
<option>2005</option>
<option>2006</option>
<option>2007</option>
<option>2008</option>
<option>2009</option>
<option>2010</option>
<option>2011</option>
<option>2012</option>
<option>2013</option>
<option>2014</option>
<option>2015</option>
<option>2016</option>
<option>2017</option>
<option>2018</option>
<option>2019</option>
<option>2020</option>
<option>2021</option>
<option>2022</option>
<option>2023</option>
<option>2024</option>
<option>2025</option>
</select>

<label>Month:</label>
<select name="pen7">
<option>January</option>
<option>Febuary</option>
<option>March</option>
<option>April</option>
<option>May</option>
<option>June</option>
<option>July</option>
<option>August</option>
<option>September</option>
<option>October</option>
<option>November</option>
<option>December</option>
</select>

<label>Day:</label>
<select name="pen8">
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>9</option>
<option>10</option>
<option>11</option>
<option>12</option>
<option>13</option>
<option>14</option>
<option>15</option>
<option>16</option>
<option>17</option>
<option>18</option>
<option>19</option>
<option>20</option>
<option>21</option>
<option>22</option>
<option>23</option>
<option>24</option>
<option>25</option>
<option>26</option>
<option>27</option>
<option>28</option>
<option>30</option>
<option>31</option>
</select>

<input type="submit" name="submit" value="Submit"><br>
<a href="project1.html" class="back"> Go back to previous page </a>
</div>
</form>
</body>
</html>


<?php

$con= mysqli_connect("127.0.0.1","root","","studentregistration");

if (isset($_POST['submit'])) {
	$a = $_POST['pen'];
	$b = $_POST['pen1'];
	$c = $_POST['pen2'];
	$d = $_POST['pen3'];
	$e = $_POST['pen4'];
	$f = $_POST['pen5'];
	$g = $_POST['pen6'];
	$h = $_POST['pen7'];
	$i = $_POST['pen8'];

	$insert = "INSERT INTO student(Name,Speciality,Sex,Contact,Country,Matricule,Year,Month,Day) values ('$a','$b','$c','$d','$e','$f','$g','$h','$i')";
	$run = mysqli_query($con,$insert);
	$checkrun = mysqli_num_rows($run);
	if ($checkrun>0 ) {
		echo "<script>alert('you have been registered successfully')</script>";
		echo "<script>windows.open('project1.html','_senf')</script>";
	}else
	{
	  echo "<script>alert('you have not been registered')</script>";
		echo "<script>windows.open('project1.html','_senf')</script>";	
	} 


	   
};

?>

