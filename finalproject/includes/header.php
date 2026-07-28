<!--
	Author: Brian Wardwell
	Date: December 11th, 2014
	PHP/MySQL Final Project
	Description: Header Include
	
-->
<!-- 
	header.php ALGORITHM
	START HTML structure, stylesheets, scripts
	START Body
		DISPLAY Web Development Course Information header
		DISPLAY Main Navigaiton
	END
-->
<html>
<head>
	<link rel="stylesheet" type="text/css" href="css/styles.css"><!--Link to main CSS styles -->
	<link rel="icon" type="image/png" href="images/logo.wave.png"><!-- added mstate logo as favicon -->
	<title>WEBD Courses</title>
</head>
<body>
		<!-- Header PHP content START -->
	<?php
		echo  "<header>Web Development Course Information</header>";
	?>
	<!-- Header PHP content END -->
	<!-- MAIN Navigation Below -->
		<ul id="nav">
			<li><a href="index.php">Home</a></li>
			<li><a href="view.php">View Records</a></li>
			<li><a href="add.php">Add Record</a></li>
			<li><a href="edit.php">Edit Record</a></li>
			<li><a href="delete.php">Delete Record</a></li>
		
		</ul>

