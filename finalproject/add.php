<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	PHP/MySQL Final Project
	Description: add.php
	/* This file prompts user to enter data for course to be added to bwardwell_db database 
	** It then pulls the data and submits it to addconfirm.php to be processed. 
	*/	
	
-->
<!-- 
	print_add.php ALGORITHM
		INCLUDE header.php
		INCLUDE db_connect.php
		DISPLAY Header
		DISPLAY Form for user input valid
		SUBMIT data to addconfirm.php for validation and processing
		INCLUDE footer.php
	END
-->
	<?php include 'includes/header.php'; ?> <!-- Header include -->
		
	<?php include 'includes/db_connect.php'; ?> <!-- Connecting to 'bwardwell_db' database -->
	

	
	<h1>Add A Course</h1>
	<form action="addconfirm.php" method="post" id="form"><!-- start of form. action="addconfirm.php"-->
		<p>Course ID: <input type="text" name="course_id" /> Course Code: <input type="text" name="course_code"  /></p>
		<p>Course Title: <input type="text" name="course_title"  /> Semester Taken: <input type="text" name="semester_taken"  /></p>
		<p>Instructor: <input type="text" name="instructor_name"  /> Year Taken: <input type="text" name="year_taken"  /></p>
		<p>Course Grade (If not yet completed, enter "NA"): <input type="text" name="course_grade"  /></p>
		<p>Course Description: <textarea name="course_desc"  rows="10" cols="40"></textarea>

	<p><input type="submit" value="Add Information" id="button"><!-- Submitting data to addconfirm.php for validation and processing -->
	</form>
	
	<?php include 'includes/footer.php';?> <!--Footer Include -->
	


	