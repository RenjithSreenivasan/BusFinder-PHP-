<?php
$server= "localhost";
$username= "root";
$password= "";
$db= "db_miniproject_g";
$conn= mysqli_connect($server,$username,$password,$db);
if(!$conn)
{
	echo "connection error";
}



?>