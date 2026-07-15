<?php

	include "db/connection.php";
		$id = $_GET['id'];
		$result = $conn->query("SELECT * FROM learners WHERE id=$id");
		$row = $result->fetch_assoc();

	if(isset($_POST['update']))
	{
		$first_name = $_POST['first_name'];
		$last_name = $_POST['last_name'];
		$email = $_POST['email'];
		$course = $_POST['course'];

		$sql = "UPDATE learners SET

		first_name='$first_name',
		last_name='$last_name',
		email='$email',
		course='$course'
		WHERE id=$id";

	if($conn->query($sql))
	{
	echo "Learner updated successfully";
	}
	else
	{
	echo "Error updating learner";
	}
	}
?>



<!DOCTYPE html>

<html>

	<head>

		<title>Edit Learner</title>
		<link rel="stylesheet" href="css/style.css">

	</head>

	<body>
		<h2>Edit Learner</h2>

		<form method="POST">

		<label>First Name</label>

		<input type="text" 
		name="first_name"
		value="<?php echo $row['first_name']; ?>">

	<br><br>

		<label>Last Name</label>
		<input type="text" 
		name="last_name"
		value="<?php echo $row['last_name']; ?>">

	<br><br>

		<label>Email</label>
		<input type="email" 
		name="email"
		value="<?php echo $row['email']; ?>">

	<br><br>

		<label>Course</label>
		<input type="text" 
		name="course"
		value="<?php echo $row['course']; ?>">

	<br><br>

		<button type="submit" name="update">
		Save Changes
		</button>

	</form>

	</body>

</html>