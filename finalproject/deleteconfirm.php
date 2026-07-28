<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	PHP/MySQL Final Project
	Description: deleteConfirm.php
	/*This file catches input data from delete.php and removes record from bwardwell_db database
	**PHP then also prints a confirmation for user that this (data summary) record has been deleted.
	*/	
-->
<!-- deleteconfirm.php ALGORITHM
	INCLUDE header.php
	INCLUDE db_connect.php
	INCLUDE validate.php
		userQuery = DELETE FROM courses WHERE
			course_id=$course_id // Primary Key
		result = mysqli_query(connect, userQuery)
	IF(!result)
		DIE (Error Message)
	ELSE
		DISPLAY Table and Data for user 
	ENDIF
	CLOSE Database Connection
END 
-->

	<?php include 'includes/header.php'; ?> <!-- Header include -->
	<?php include 'includes/db_connect.php'; ?> <!-- Connecting to 'bwardwell_db' database -->
	
	<?php include 'includes/validate.php' ?><!-- validate.php checks inputed data from form for empty variables. "else" sends to appropriate .php for processing -->
	
	<?php 
			// Removing recordset from MySQL Database 	
			$userQuery = "DELETE FROM courses WHERE
				course_id='$course_id'"; // Primary Key = "course_id"

			
			$result = mysqli_query($connect, $userQuery);

	if (!$result) // Error message if no results
	{
		die("Could not successfully run query ($userQuery) from $db: " .	
			mysqli_error($connect) );
	}
	else
	{
		// Printing table and data confirmation for user 
		print("<h1>You entered the following data:</h1>");
		print("<table border = \"1\">");
		print("<tr><th>Field</th><th>Value</th><th></tr>");
		print("<tr><td>Course ID:</td><td>$course_id</td></tr>");
		print("<tr><td>Course Code:</td><td>$course_code.</td></tr>");
		print("<tr><td>Course Title:</td><td>$course_title.</td></tr>");
		print("<tr><td>Course Description:</td><td>$course_desc</td></tr>");
		print("<tr><td>Semester Taken:</td><td>$semester_taken</td></tr>");
		print("<tr><td>Year Taken:</td><td>$year_taken</td></tr>");
		print("<tr><td>Instructor:</td><td>$instructor_name</td></tr>");
		print("</table>");
		
	}
		
	
		mysqli_close($connect); // closing the database 
			
	
	?>
	
	<?php include 'includes/footer.php';?> <!--Footer Include -->
	
