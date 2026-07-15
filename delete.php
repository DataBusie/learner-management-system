<?php
	include "db/connection.php";

	// Get the learner ID from the link
	$id = $_GET['id'];

	// Delete learner from database
	$sql = "DELETE FROM learners WHERE id=$id";

	if($conn->query($sql) === TRUE)
	{
    echo "Learner deleted successfully";

    // Return to homepage
    header("Location: index.php");
	}

	else
	{
    echo "Error deleting learner: " . $conn->error;
	}
?>