<?php
	$host = "localhost";
	$user = "projetos";
	$pass = "projetos";
	$bd = "projetos";
	
	$conn = mysql_connect ($host, $user, $pass) or die (mysql_error);
	mysql_select_db ($bd) or die (mysql_error); 
?>