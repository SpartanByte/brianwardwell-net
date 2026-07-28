<!--
	Author: Brian Wardwell
	Date: December 15th, 2014
	PHP/MySQL Final Project
	Description: Footer Include
	
-->
<!-- 
	footer.php ALGORITHM
	DISPLAY div id=footer 
	DISPLAY footer navigation
	DISPLAY MSCTC logo with appropriate link to Web Development programs_majors
		DISPLAY personal footer information: email, copyright, name, date
	END
-->


	<div id="footer">
		<p><a href="index.php">Home</a> <a href="view.php">View Records</a> <a href="add.php">Add Records</a> <a href="edit.php">Edit Records</a> <a href="delete.php">Delete Records</a></p>
		<img src="images/mstate.jpg" width="400" height="121" />
		<p>Visit: <a href=\"https://www.minnesota.edu/programs_majors.php?prog_code=325#/\" target=\"_blank\">Web Development at Minnesota State Community and Technical College</a></p>
	<!-- Footer PHP content START -->
	<?php
		echo "<p>&copy; Brian Wardwell, December 15th 2014, Email: <a href=\"mailto:brian_wardwell@my.minnesota.edu\">brian_wardwell@my.minnesota.edu</a><br />";
	?>
	<!-- Footer PHP content END -->
</div><!--- end of #footer div -->
</body>
</html>
