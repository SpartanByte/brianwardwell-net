<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	PHP/MySQL Final Project
	Description: deleteConfirm.php
	/*This file catches input data from delete.php and removes record from bwardwell_db database
	**PHP then also prints a confirmation for user that this (data summary) record has been deleted.
	*/	
-->
<!-- validate.php ALGORITHM
	GET user input from appropriate submitted form
		$variable  = $_POST['field'] (For each field)
		IF (empty(requiredVariable)
			DIE(Error Message) // for all required fields
	END
	Note: If no empty fields, the appropriate .php file continues processing 

-->
	<?php
			// Getting data from user input form. Assigning to variables for each form field. 
			$course_id = $_POST['course_id'];
			$course_code = $_POST['course_code'];
			$course_title = $_POST['course_title'];
			$semester_taken = $_POST['semester_taken'];
			$instructor_name = $_POST['instructor_name'];
			$year_taken = $_POST['year_taken'];
			$course_grade = $_POST['course_grade'];
			$course_desc = $_POST['course_desc'];
			// Checking input for all required fields (all except course grades)
			if(empty($course_id)){
				die("<h2>ERROR: All fields except Course Grade are required please try again</h2>");
			}
			if(empty($course_code)){
				die("<h2>ERROR: All fields except Course Grade are required please try again</h2>");
			}
			if(empty($course_title)){
				die("<h2>ERROR: All fields except Course Grade are required please try again</h2>");
			}
			if(empty($semester_taken)){
				die("<h2>ERROR: All fields except Course Grade are required please try again</h2>");
			}
			if(empty($instructor_name)){
				die("<h2>ERROR: All fields except Course Grade are required please try again</h2>");
			}
			if(empty($year_taken)){
				die("<h2>ERROR: All fields except Course Grade are required please try again</h2>");
			}
			if(empty($course_desc)){
				die("<h2>ERROR: All fields except Course Grade are required please try again</h2>");
			}
	
	?>

