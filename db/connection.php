<?php
	$servername = "localhost";
	$username = "final2025";
	$password = "2025complete";
	$database = "learner_registration";

// Create connection
	$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
	if (!$conn) {
		die("Connection failed: " . mysqli_connect_error());
	}

	echo "Connected successfully!";
?>