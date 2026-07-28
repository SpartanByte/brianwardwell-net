<!--
	Author: Brian Wardwell
	Date: December 11th, 2014
	PHP/MySQL Final Project
	Description: index.php
	
-->
<!--
	index.php ALGORITHM
		INCLUDE header.php 
		INCLUDE footer.php
	END
	Note: this file does not need to connect to database, that include is not in this file.
--->
		<?php include 'includes/header.php'; ?> <!-- Header include -->
		

		
		<h1 id="welcome1">Welcome to Web Development</h1><!-- First slidein animation "Welcome" -->
		<h1 id="welcome2">at Minnesota Community and Technical College</h1><!-- Second, delayed/slower ending slidein animation "Welcome" -->
		<h1>Please choose above to update your course records into the database</h1>
		<h3>Updated January 5th, 2015</h3>
		<p>This is a Web Application built to manage courses that I have taken in school. Records can be added, modified, deleted or viewed. Attributes that can me modified include instructors name, 
		grade received, course ID, course description, semester taken, and so on.</p>
		


		
		
	
		
		<?php include 'includes/footer.php';?> <!--Footer Include -->