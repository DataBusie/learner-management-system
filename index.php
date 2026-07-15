<?php
	include "db/connection.php";

	if(isset($_POST['save']))
	{
		$first_name = $_POST['first_name'];
		$last_name = $_POST['last_name'];
		$email = $_POST['email'];
		$course = $_POST['course'];

		$sql = "INSERT INTO learners (first_name, last_name, email, course)
		VALUES ('$first_name', '$last_name', '$email', '$course')";

	if($conn->query($sql) === TRUE)
	{
		echo "Learner saved successfully!";
	}
	else
	{
		echo "Error: " . $conn->error;
	}
	}
?>

<!DOCTYPE html>
	<html lang="en">
	<h1 style="text-align:center;">Learner Registration System</h1>

	<head>

		<title>Learner Registration</title>

		<link rel="stylesheet" href="css/style.css">

	</head>

	<body>

		<div class="container">

		<h2>Learner Registration</h2>

		<form action="" method="POST">

			<label>First Name</label>
			<input type="text" name="first_name" placeholder="Enter first name">

			<label>Last Name</label>
			<input type="text" name="last_name" placeholder="Enter last name">

			<label>Email</label>
			<input type="email" name="email" placeholder="Enter email">

			<label>Course</label>
			<input type="text" name="course" placeholder="Enter course">

		   <button type="submit" name="save">Save Learner</button>

		</form>
	
		<h2>Registered Learners</h2>

		<table border="1" width="100%">

			<tr>
				<th>ID</th>
				<th>First Name</th>
				<th>Last Name</th>
				<th>Email</th>
				<th>Course</th>
				<th>Action</th>
			</tr>

<?php
	$result = $conn->query("SELECT * FROM learners");

		while($row = $result->fetch_assoc())
	{

?>

	<tr>
		<td><?php echo $row['id']; ?></td>
		<td><?php echo $row['first_name']; ?></td>
		<td><?php echo $row['last_name']; ?></td>
		<td><?php echo $row['email']; ?></td>
		<td><?php echo $row['course']; ?></td>
		<td>
			<a href="edit.php?id=<?php echo $row['id']; ?>">
			Edit
			</a>

|
			<a href="delete.php?id=<?php echo $row['id']; ?>"
			onclick="return confirm('Are you sure you want to delete this learner?');">
			Delete
			</a>
		</td>
	</tr>
<?php

}

?>
		</table>
		</div>
	</body>
</html>