<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	File: print_table.php
	/* To try something different as far as learning what/what not to include, I decided to use it for this (going to view.php) because
	** retrieving data from the database (view) should always be the same process. 
	*/

--> 
<!-- 
	print_table.php ALGORITHM
	DISPLAY "View Records"
		viewQuery = SELECT * FROM courses
		result = mysqli_query(connect, viewQuery)
		IF (!result)
			DIE(Display Error Message)
		IF (rows = 0)
			Print Error Message
		ELSE
			DISPLAY Table Start, Caption, Table Headers
			WHILE(row=mysqli_fetch_assoc(result)
				DISPLAY row ['field']
			ENDWHILE
		ENDIF
		DISPLAY end of table
	END 
-->
	
	<?php
	
		print("<h1>View Records</h1>"); // Printing page header
		/// Getting data from lp8345gv_sw20 database 
		$viewQuery = "SELECT * FROM courses";
		$result = mysqli_query($connect, $viewQuery);
		// if no result DIE
		if(!$result)
		{
			die("Uhoh, Could not successfully run query ($viewQuery) from $db:
				". mysqli_error($connect));
		}
		// If rows = 0, Display Error Message
		if(mysqli_num_rows($result) == 0)
		{
			print("Oops! No records found with query $viewQuery");
		}
		else
		{
			print("<table border = \"1\">"); // Printing start of table
			print("<caption>Web Development Courses</caption>");
			print("<tr><th>Course ID</th><th>Course Code</th><th>Title</th><th>Description</th><th>Semester Taken</th><th>Year Taken</th><th>Instructor</th><th>Grade</th></tr>");
			while($row = mysqli_fetch_assoc($result))
			{
				print("<tr><td>".$row['course_id']. // Printing each field in table (While loop)
					"</td><td>".$row['course_code'].
					"</td><td>".$row['course_title'].
					"</td><td>".$row['course_desc'].
					"</td><td>".$row['semester_taken'].
					"</td><td>".$row['year_taken'].
					"</td><td>".$row['instructor_name'].
					"</td><td>".$row['course_grade']."</td></tr>");
			}
		print("</table>"); // Ending table 
		}
	
	?>