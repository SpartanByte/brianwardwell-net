<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	PHP/MySQL Final Project
	Description: addConfirm.php
	/*This file catches input data from add.php and inserts record from bwardwell_db database
	**PHP then also prints a confirmation for user that this (data summary) record has been added.
	*/	
	
-->
<!-- addconfirm.php ALGORITHM
	INCLUDE header.php
	INCLUDE db_connect.php
	INCLUDE validate.php
		userQuery = INSERT INTO courses
			(courses_ide, course_code, course_title, course_desc, semester_taken, year_taken, instructor_name, course_grade)
			VALUES($course_id, $course_code, $course_title, $course_desc, $semester_taken, $year_taken, $instructor_name, $course_grade)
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
			// Inserting data into MySQL database. 
			$userQuery = "INSERT INTO courses
				(course_id, course_code, course_title, course_desc, semester_taken, year_taken, instructor_name, course_grade)
				VALUES ('$course_id', '$course_code', '$course_title', '$course_desc', '$semester_taken', '$year_taken', '$instructor_name', '$course_grade')";
			
			$result = mysqli_query($connect, $userQuery);

	if (!$result) // Error message if no results
	{
		die("Could not successfully run query ($userQuery) from $db: " .	
			mysqli_error($connect) );
	}
	else
	{
		// Printing confirmation for user. One Variable per row. 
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
		
	
		mysqli_close($connect); //Closing connection to database 
			
	
	?>
	
	<?php include 'includes/footer.php';?> <!--Footer Include -->
