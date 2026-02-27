<?php
	//function connexion_a_mysql(){
		$mysql_server_ip = "localhost";
		$mysql_username = "root";
		$mysql_password = "";	//Can change if necessary
		$mysql_database_name = "projet UML.IHM";	//Can change if necessary

		if (mysql_connect($mysql_server_ip,$mysql_username,$mysql_password) == false){	
			echo "Could not connect to database";
		}
		else{
			if (mysql_select_db($mysql_database_name) == false){
				echo "Could not select the corresponding database";
			}
			else{
				//echo "Connection Established";
			}
		}

	//}
?>