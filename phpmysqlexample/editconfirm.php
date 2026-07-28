<!--
	Author: Brian Wardwell
	Date: December 11th, 2014
	PHP/MySQL Final Project
	Description: editConfirm.php
	/*This file catches input data from add.php and updates record from bwardwell_db database
	**PHP then also prints a confirmation for user that this (data summary) record has been updated.
	*/	
	
-->
<!-- editconfirm.php ALGORITHM
	INCLUDE header.php
	INCLUDE db_connect.php
	INCLUDE validate.php
		userQuery = UPDATE courses SET
			course_id=$course_id, course_code=$course_code, course_title=$course_title, course_desc=$course_desc,
					semester_taken=$semester_taken, year_taken=$year_taken, instructor_name=$instructor_name, course_grade=$course_grade
					WHERE course_id=$course_id" // Primary Key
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
			// Updating MySQL database 
			$userQuery = "UPDATE courses SET 
				course_id='$course_id', course_code='$course_code', course_title='$course_title', course_desc='$course_desc',
					semester_taken='$semester_taken', year_taken='$year_taken', instructor_name='$instructor_name', course_grade='$course_grade'
					WHERE course_id='$course_id'"; // Primary Key =  course_id 

			
			$result = mysqli_query($connect, $userQuery);

	if (!$result) // Error message if no results
	{
		die("Could not successfully run query ($userQuery) from $db: " .	
			mysqli_error($connect) );
	}
	else
	{
		// Displaying Table and Data Confirmation for User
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
		
	
		mysqli_close($connect); // Closing the Database
			
	
	?>
	
	<?php include 'includes/footer.php';?> <!--Footer Include -->
	
