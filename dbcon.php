<?php
	
	$conn = mysqli_connect('localhost','root','','store');

	if ($conn == false) 
	{
		echo "Database connection failed";
	}
?>