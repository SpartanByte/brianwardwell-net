<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	PHP/MySQL Final Project
	Description: delete.php
	/* This file prompts user to enter data for course to be deleted from bwardwell_db database 
	** It then pulls the data and submits it to deleteconfirm.php to be processed. 
	*/		
-->
<!-- 
	delete.php ALGORITHM
		INCLUDE header.php
		INCLUDE db_connect.php
		DISPLAY Header
		DISPLAY Form for user input valid
		SUBMIT data to deleteconfirm.php for validation and processing
		INCLUDE footer.php
	END
-->
	<?php include 'includes/header.php'; ?> <!-- Header include -->
		
	<?php include 'includes/db_connect.php'; ?> <!-- Connecting to 'bwardwell_db' database -->
	

	
	<h1>Remove A Course</h1>
	<h3>Note: <strong>all</strong> fields required except "Course Grade".</h3>
	<form action="deleteconfirm.php" method="post"><!--Start of form. action="deleteconfirm.php" -->
		<p>Course ID: <input type="text" name="course_id" /> Course Code: <input type="text" name="course_code"  /></p>
		<p>Course Title: <input type="text" name="course_title"  /> Semester Taken: <input type="text" name="semester_taken"  /></p>
		<p>Instructor: <input type="text" name="instructor_name"  /> Year Taken: <input type="text" name="year_taken"  /></p>
		<p>Course Grade (If not yet completed, enter "NA"): <input type="text" name="course_grade"  /></p>
		<p>Course Description: <textarea name="course_desc"  rows="10" cols="40"></textarea>

	<p><input type="submit" value="Delete Information"><!-- Submitting data to deleteconfirm.php for validation and processing -->
	</form>
	
	<?php include 'includes/footer.php';?> <!--Footer Include -->