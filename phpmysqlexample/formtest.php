	<?php include 'includes/header.php'; ?> <!-- Header include -->

	<h1>Add A Course</h1>
	<form action="myform.php" method="post">
		<p>Course ID: <input type="text" name="course_id" /> Course Code: <input type="text" name="course_code" /></p>
		<p>Course Title: <input type="text" name="course_title" /> Semester Taken: <input type="text" name="sem_taken" /></p>
		<p>Instructor: <input type="text" name="instr_name" /> Year Taken: <input type="text" name="year_taken" /></p>
		<p>Course Grade (If not yet completed, enter "NA"): <input type="text" name="course_grade" /></p>
		<p>Course Description: <textarea name="course_desc" rows="10" cols="40"></textarea>

	<p><input type="submit" value="Add This Course"></p>
	</form>
	
	<?php include 'includes/footer.php';?> <!--Footer Include -->