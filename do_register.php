<?php
	require_once 'inc/config.inc.php';

	$user = mysqli_real_escape_string($link, $_POST["user"]);
	$pass = mypass(mysqli_real_escape_string($link, $_POST["pass"]));
	$email = mysqli_real_escape_string($link, $_POST["email"]);
	
	$sql= "insert into users(user, pass, email) 
		values('$user','$pass','$email')";

	if (mysqli_query($link, $sql) === TRUE) {
		header("Location: homepage.php");   
	} else {
		echo "Error: " . $db->error;
	}
?>
