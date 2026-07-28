<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	PHP/MySQL Final Project
	Description: view.php
	// This file displays all records in the "courses" table in bwardwell_db
-->
<!--
	view.php ALGORITHM
	INCLUDE header.php, db_connect.php
	DISPLAY Page Header
	viewQuery = SELECT * FROM courses
	result = mysqli_query(connect, viewQuery)
		if(!result)
			die("Error Message")
		ENDIF
		if(mysqli_error(result == 0)
			DISPLAY Error Message
		else	
			DISPLAY "Web Development Courses"
			DISPLAY Start of Table
			Display Table Headings
			WHILE (row = mysqli_fetch_assoc(result))
				DISPLAY row ['field']
			ENDWHILE
			DISPLAY End of Table
		ENDIF 
		CLOSE connection
		INCLUDE footer.php
	END 

-->
	<?php include 'includes/header.php'; ?> <!-- Header include -->
		
	<?php include 'includes/db_connect.php'; ?> <!-- Connecting to 'bwardwell_db' database -->
	
	<?php include 'includes/print_table.php'; ?><!-- Including print_table.php -->
		
	<?php 
	
		mysqli_close($connect); // Closing Database
			
	
	?>
	
	<?php include 'includes/footer.php';?> <!--Footer Include -->
	